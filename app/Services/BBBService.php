<?php

namespace App\Services;

use BigBlueButton\BigBlueButton;
use BigBlueButton\Parameters\CreateMeetingParameters;
use BigBlueButton\Parameters\GetRecordingsParameters;
use BigBlueButton\Parameters\JoinMeetingParameters;
use BigBlueButton\Parameters\DeleteRecordingsParameters;

class BBBService
{
    protected $bbb;

    public function __construct()
    {
        // Pass the base URL and secret as individual arguments
        $this->bbb = new BigBlueButton('https://liveclass.rafusoft.com/bigbluebutton/', 'ZuuleGxhQTyBU7khxNmOFvnfm6snYcUQddKLE9xnc');
    }

    public function createMeeting($meetingId, $meetingName)
    {
        $createParams = new CreateMeetingParameters($meetingId, $meetingName);
        $createParams->setRecord(true);
        return $this->bbb->createMeeting($createParams);
    }

    public function joinMeeting($meetingId, $username, $password)
    {
        $joinParams = new JoinMeetingParameters($meetingId, $username, $password);
        $joinParams->setRedirect(true);

        return $this->bbb->getJoinMeetingURL($joinParams);
    }

    public function getMeetings()
    {
        // Fetch the meetings from BigBlueButton
        $response = $this->bbb->getMeetings();

        // Check if the response was successful
        if ($response->getReturnCode() === 'SUCCESS') {
            return $response->getMeetings();
        } else {
            return ['error' => 'Could not retrieve meetings'];
        }
    }

    public function getAllRecordings()
    {
        // Create an instance of GetRecordingsParameters
        $recordingsParams = new GetRecordingsParameters();

        // Fetch all recordings using the parameters
        return $this->bbb->getRecordings($recordingsParams);
    }


    public function deleteRecording($recordingId)
    {
        $deleteParams = new DeleteRecordingsParameters($recordingId);
        $response = $this->bbb->deleteRecordings($deleteParams);

        if ($response->getReturnCode() === 'SUCCESS') {
            return ['success' => 'Recording deleted successfully'];
        } else {
            return ['error' => 'Failed to delete the recording'];
        }
    }




}

