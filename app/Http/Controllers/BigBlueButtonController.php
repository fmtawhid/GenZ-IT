<?php

namespace App\Http\Controllers;

use App\Services\BBBService;
use Illuminate\Http\Request;
use Modules\Course\app\Models\LiveClass;

class BigBlueButtonController extends Controller
{
    protected $bbbService;

    public function __construct(BBBService $bbbService)
    {
        $this->bbbService = $bbbService;
    }



    public function createMeeting_admin()
    {

        $response = $this->bbbService->getAllRecordings();

        $record = [];

        $rawXml = $response->getRawXml();

        $recordings = $rawXml->recordings;

        foreach ($recordings->recording as $recording) {
            $recordingId = (string) $recording->recordID;
            $recordingName = (string) $recording->name;
            $recordingUrl = (string) $recording->playback->format->url; // Example for mp4 format

            $record[] = [
                'recordingId' => $recordingId,
                'recordingName' => $recordingName,
                'recordingUrl' => $recordingUrl
            ];

        }
        return view('live.index', compact('record'));
    }

    public function createMeeting($id, Request $request)
    {
        $meetingId = $request->input('meeting_id', uniqid()); // Generate a unique ID if not provided
        $meetingName = $request->input('name');


        $response = $this->bbbService->createMeeting($meetingId, $meetingName);


        $rawXml = $response->getRawXml();

        if ($rawXml->returncode == 'SUCCESS') {
            $moderatorPW = (string) $rawXml->moderatorPW;

            $liveClass = LiveClass::find($id);
            $liveClass->meetingID = (string) $rawXml->meetingID;
            $liveClass->attendeePW = (string) $rawXml->attendeePW;
            $liveClass->moderatorPW = $moderatorPW; // Use the extracted moderator password
            $liveClass->status = "Running";
            $liveClass->save();

            $joinUrl = $this->bbbService->joinMeeting($meetingId, 'Instructor', $moderatorPW);

            return redirect()->away($joinUrl);
        } else {
            return response()->json(['error' => 'Failed to create meeting: ' . (string) $rawXml->message], 500);
        }
    }



    public function joinMeeting($password, $meetingId, Request $request)
    {
        $username = auth()->user()->name;
        $joinUrl = $this->bbbService->joinMeeting($meetingId, $username, $password);
        return redirect()->away($joinUrl);
    }


    public function listMeetings()
    {
        $meetings = $this->bbbService->getMeetings();
        // return response()->json($meetings);
        dd($meetings);
    }


    public function endMetting($id)
    {
        $liveClass = LiveClass::find($id);
        $liveClass->status = "End";
        $liveClass->save();
        return redirect()->back()->with('success', 'Class End');
    }


    public function recordings()
    {
        $response = $this->bbbService->getAllRecordings();

        $record = [];

        $rawXml = $response->getRawXml();

        $recordings = $rawXml->recordings;

        foreach ($recordings->recording as $recording) {
            $recordingId = (string) $recording->recordID;
            $recordingName = (string) $recording->name;
            $recordingUrl = (string) $recording->playback->format->url; // Example for mp4 format

            $record[] = [
                'recordingId' => $recordingId,
                'recordingName' => $recordingName,
                'recordingUrl' => $recordingUrl
            ];
        }
        return view('liveclass::recordings', compact('record'));
    }


    public function delete($id)
    {
        try {
            // Call the delete recording service
            $response = $this->bbbService->deleteRecording($id);
            return redirect()->back()->with('success', 'Recording deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

}
