<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Course;
use App\Models\CourseChapterItem;
use App\Models\CourseChapterLesson;
use App\Models\CourseProgress;
use App\Models\CourseReview;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizResult;
use App\Models\User;
use App\Rules\CustomRecaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Modules\Course\app\Models\LiveClass;

class LearningController extends Controller {
    function index(string $slug) {
        $course = Course::active()->with([
            'chapters',
            'chapters.chapterItems',
            'chapters.chapterItems.lesson',
            'chapters.chapterItems.quiz',
        ])->withTrashed()->where('slug', $slug)->first();
        Session::put('course_slug', $slug);
        Session::put('course_title', $course->title);

        $currentProgress = CourseProgress::where('user_id', userAuth()->id)
            ->where('course_id', $course->id)
            ->where('current', 1)
            ->orderBy('id', 'desc')
            ->first();

        $alreadyWatchedLectures = CourseProgress::where('user_id', userAuth()->id)
            ->where('course_id', $course->id)
            ->where('type', 'lesson')
            ->where('watched', 1)
            ->pluck('lesson_id')
            ->toArray();

        $alreadyCompletedQuiz = CourseProgress::where('user_id', userAuth()->id)
            ->where('course_id', $course->id)
            ->where('type', 'quiz')
            ->where('watched', 1)
            ->pluck('lesson_id')
            ->toArray();

        $announcements = Announcement::where('course_id', $course->id)->orderBy('id', 'desc')->get();

        $courseLectureCount = CourseChapterItem::whereHas('chapter', function ($q) use ($course) {
            $q->where('course_id', $course->id);
        })->count();

        $courseLectureCompletedByUser = CourseProgress::where('user_id', userAuth()->id)
            ->where('course_id', $course->id)->where('watched', 1)->count();
        $courseCompletedPercent = $courseLectureCount > 0 ? ($courseLectureCompletedByUser / $courseLectureCount) * 100 : 0;

        if (!$currentProgress) {
            $lessonId = @$course->chapters?->first()?->chapterItems()?->first()?->lesson->id;
            if ($lessonId) {
                $currentProgress = CourseProgress::create([
                    'user_id'    => userAuth()->id,
                    'course_id'  => $course->id,
                    'chapter_id' => $course->chapters->first()->id,
                    'lesson_id'  => $lessonId,
                    'current'    => 1,
                ]);
            }
        }
        return view('frontend.pages.learning-player.index', compact(
            'course',
            'currentProgress',
            'announcements',
            'courseCompletedPercent',
            'courseLectureCount',
            'courseLectureCompletedByUser',
            'alreadyWatchedLectures',
            'alreadyCompletedQuiz'
        ));
    }

    function getFileInfo(Request $request) {
        // set progress status
        CourseProgress::where('course_id', $request->courseId)->update(['current' => 0]);
        $progress = CourseProgress::updateOrCreate(
            [
                'user_id'    => userAuth()->id,
                'course_id'  => $request->courseId,
                'chapter_id' => $request->chapterId,
                'lesson_id'  => $request->lessonId,
                'type'       => $request->type,
            ],
            [
                'current' => 1,
            ]
        );

        if ($request->type == 'lesson') {
            $fileInfo = array_merge(CourseChapterLesson::select(['id', 'file_path', 'storage', 'file_type', 'downloadable', 'description'])->findOrFail($request->lessonId)->toArray(), ['type' => 'lesson']);
            return response()->json([
                'file_info' => $fileInfo,
            ]);  
        } elseif($request->type == 'liveClass'){
            $liveClassInfo = LiveClass::select(['id', 'title', 'description', 'start_time', 'start_date', 'status', 'attendeePW' , 'meetingID'])
            ->findOrFail($request->lessonId)
            ->toArray();
        
        return response()->json([
            'file_info' => array_merge($liveClassInfo, ['type' => 'liveClass']),
        ]);
        } 
        elseif ($request->type == 'document') {
            $fileInfo = array_merge(CourseChapterLesson::select(['id', 'file_path', 'storage', 'file_type', 'downloadable', 'description'])->findOrFail($request->lessonId)->toArray(), ['type' => 'document']);
            if ('pdf' == $fileInfo['file_type']) {
                return response()->json([
                    'view'      => view('frontend.pages.learning-player.partials.pdf-viewer', ['file_path'=>$fileInfo['file_path']])->render(),
                    'file_info' => $fileInfo,
                ]);
            }elseif ('docx' == $fileInfo['file_type']) {
                return response()->json([
                    'view'      => view('frontend.pages.learning-player.partials.docx-viewer', ['file_path'=>$fileInfo['file_path']])->render(),
                    'file_info' => $fileInfo,
                ]);
            } else {
                return response()->json([
                    'file_info' => $fileInfo,
                ]);
            }
        } else {
            $fileInfo = array_merge(Quiz::findOrFail($request->lessonId)->toArray(), ['type' => 'quiz']);

            return response()->json([
                'file_info' => $fileInfo,
            ]);
        }
    }

    function makeLessonComplete(Request $request) {
        $progress = CourseProgress::where(['lesson_id' => $request->lessonId, 'user_id' => userAuth()->id, 'type' => $request->type])->first();
        if ($progress) {
            $progress->watched = $request->status;
            $progress->save();
            return response()->json(['status' => 'success', 'message' => __('Updated successfully.')]);
        } else {
            if ($request->status == 0) {
                return;
            }

            return response()->json(['status' => 'error', 'message' => __('You didnt watched this lesson')]);
        }
    }

    function downloadResource(string $lessonId) {
        $resource = CourseChapterLesson::findOrFail($lessonId);
        if (!\File::exists(public_path($resource->file_path))) {
            return redirect()->back()->with(['alert-type' => 'error', 'message' => __('Links is broke or some thing went wrong')]);
        }
        return response()->download(public_path($resource->file_path));
    }

    function quizIndex(string $id) {
        $attempt = QuizResult::where('user_id', userAuth()->id)->where('quiz_id', $id)->count();
        $quiz = Quiz::withCount('questions')->findOrFail($id);
        $quizResult = QuizResult::where('user_id', userAuth()->id)->latest()->first();
        if ($attempt >= $quiz->attempt) {
            return redirect("/student/learning/quiz-result/$id/$quizResult->id");
        }

        return view('frontend.pages.learning-player.quiz-index', compact('quiz', 'attempt'));
    }

    function quizStore(Request $request, string $id) {
        $grad = 0;
        $result = [];
        $quiz = Quiz::findOrFail($id);
    
        // Calculate the grade and result array
        foreach ($request->question ?? [] as $key => $questionAns) {
            $question = QuizQuestion::findOrFail($key);
            $answer = $question->answers->where('correct', 1)->pluck('id')->toArray();
    
            if (in_array($questionAns, $answer)) {
                $grad += $question->grade;
            }
            $result[$key] = [
                "answer"  => $questionAns,
                "correct" => in_array($questionAns, $answer),
            ];
        }
    
        // Check if a quiz result already exists for this user and quiz
        $existingResult = QuizResult::where('user_id', userAuth()->id)
                                    ->where('quiz_id', $id)
                                    ->first();
    
        if ($existingResult) {
            // Update the existing result
            $existingResult->update([
                'result'     => json_encode($result),
                'user_grade' => $grad,
                'status'     => $grad >= $quiz->pass_mark ? 'pass' : 'failed',
            ]);
            $quizResult = $existingResult;
        } else {
            // Create a new result
            $quizResult = QuizResult::create([
                'user_id'    => userAuth()->id,
                'quiz_id'    => $id,
                'result'     => json_encode($result),
                'user_grade' => $grad,
                'status'     => $grad >= $quiz->pass_mark ? 'pass' : 'failed',
            ]);
        }
    
        // Redirect to the result page
        return redirect()->route('student.quiz.result', ['id' => $id, 'result_id' => $quizResult->id]);
    }
    

    function quizResult(string $id, string $resultId) {
        $attempt = QuizResult::where('user_id', userAuth()->id)->where('quiz_id', $id)->count();
        $quiz = Quiz::withCount('questions')->findOrFail($id);
        $quizResult = QuizResult::findOrFail($resultId);

        return view('frontend.pages.learning-player.quiz-result', compact('quiz', 'attempt', 'quizResult'));
    }

   


    public function seeResult($quiz_id){
        
        $quizResult = QuizResult::with('user')->where('quiz_id', $quiz_id)->get();
        $passed = QuizResult::where('quiz_id', $quiz_id)->where('status', 'passed')->get();
        $passed = count($passed);
        return view('frontend.instructor-dashboard.course.partials.result',  compact('quizResult','passed'));
    }

    function addReview(Request $request) {
        $request->validate([
            'course_id'            => ['required', 'exists:courses,id'],
            'rating'               => ['required', 'integer', 'min:1', 'max:5'],
            'review'               => ['required', 'max: 1000', 'string'],
            'g-recaptcha-response' => Cache::get('setting')->recaptcha_status === 'active' ? ['required', new CustomRecaptcha()] : 'nullable',
        ], [
            'rating.required'               => __('rating filed is required'),
            'rating.integer'                => __('rating have to be an integer'),
            'review.required'               => __('review filed is required'),
            'g-recaptcha-response.required' => __('Please complete the recaptcha to submit the form'),
        ]);

        $review = CourseReview::where(['course_id' => $request->course_id, 'user_id' => userAuth()->id])->first();
        if ($review) {
            return redirect()->back()->with(['alert-type' => 'error', 'message' => __('Already added review')]);
        }

        CourseReview::create([
            'course_id' => $request->course_id,
            'user_id'   => userAuth()->id,
            'rating'    => $request->rating,
            'review'    => $request->review,
        ]);

        return redirect()->back()->with(['alert-type' => 'success', 'message' => __('Review added successfully')]);

    }

    function fetchReviews(Request $request, string $courseId) {
        $reviews = CourseReview::where(['course_id' => $courseId, 'status' => 1])->orderBy('id', 'desc')->paginate(8, ['*'], 'page', $request->page ?? 1);
        return response()->json([
            'view'       => view('frontend.pages.learning-player.partials.review-card', compact('reviews'))->render(),
            'page'       => $request->page,
            'last_page'  => $reviews->lastPage(),
            'data_count' => $reviews->count(),
        ]);
    }
}
