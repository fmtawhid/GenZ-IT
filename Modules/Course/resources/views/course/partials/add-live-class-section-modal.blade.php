<div class="modal-header">
    <h6 class="modal-title fs-5" id="">{{ __('Add Live Class') }}</h6>
  </div>
  
  <div class="">
      <form action="{{ route('admin.course-chapter.lesson.liveClass.store') }}" method="POST" class="add_lesson_form instructor__profile-form">
          @csrf
          <input type="hidden" name="course_id" value="{{ $courseId }}">
          <input type="hidden" name="chapter_id" value="{{ $chapterId }}">
          <input type="hidden" name="type" value="{{ $type }}">
  
          <div class="">
              <div class="form-grp">
                  <label for="chapter">{{ __('Chapter') }} <code>*</code></label>
                  <select name="chapter" id="chapter" class="chapter form-control">
                      <option value="">{{ __('Select') }}</option>
                      @foreach ($chapters as $chapter)
                          <option @selected($chapterId == $chapter->id) value="{{ $chapter->id }}">{{ $chapter->title }}</option>
                      @endforeach
                  </select>
              </div>
          </div>
  
         
              <div class="form-grp">
                  <label for="title">{{ __('Title') }} <code>*</code></label>
                  <input id="title" name="title" type="text" value="" class="form-control">
              </div>
     
  
          <div class="row">
              <div class="col-md-6">
                  <div class="form-grp">
                      <label for="start_date">{{ __('Start Date') }} <code>*</code></label>
                      <input id="start_date" name="start_date" type="date" value="" class="form-control">
                  </div>
              </div>
              <div class="col-md-6">
                  <div class="form-grp">
                      <label for="start_time">{{ __('Start Time') }} <code>*</code></label>
                      <input id="start_time" name="start_time" type="time" value="" class="form-control">
                  </div>
              </div>
          </div>

          <div class="form-grp">
            <label for="description">{{ __('Description') }} <code>Optional</code></label>
            <textarea name="description" id="description" cols="30" class="form-control"></textarea>
        </div>

          <div class="modal-footer">
              <button type="submit" class="btn btn-primary submit-btn" >{{ __('Create') }}</button>
          </div>
      </form>
  </div>
  
  