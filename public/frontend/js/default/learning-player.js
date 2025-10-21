"use strict";
const csrf_token = $("meta[name='csrf-token']").attr("content");

const placeholder = `<div class="player-placeholder">
<div class="preloader-two player">
    <div class="loader-icon-two player"><img src="${preloader_path}" alt="Preloader"></div>
</div>
</div>`;

function extractGoogleDriveVideoId(url) {
    // Regular expression to match Google Drive video URLs
    var googleDriveRegex =
        /(?:https?:\/\/)?(?:www\.)?(?:drive\.google\.com\/(?:uc\?id=|file\/d\/|open\?id=)|youtu\.be\/)([\w-]{25,})[?=&#]*/;

    // Try to match the URL with the regular expression
    var match = url.match(googleDriveRegex);

    // If a match is found, return the video ID
    if (match && match[1]) {
        return match[1];
    } else {
        return null;
    }
}

function showSidebar() {
    $(".wsus__course_sidebar").addClass("show");
}

function hideSidebar() {
    $(".wsus__course_sidebar").removeClass("show");
}

$(document).ready(function () {
    $(document).on('contextmenu', function (e) {
        e.preventDefault();
        return false;
    });
    $(document).on('keydown', function (e) {
        if (e.which === 123 ||
            (e.ctrlKey && e.shiftKey && (e.which === 'I'.charCodeAt(0) || e.which === 'J'.charCodeAt(0))) ||
            (e.ctrlKey && e.which === 'U'.charCodeAt(0))) {
            e.preventDefault();
            return false;
        }
    });

    //image popup init
    $(document).on("click", ".image-popup", function () {
        $.magnificPopup.open({
            items: {
                src: $(this).attr("src"),
            },
            type: "image",
        });
    });
    document.addEventListener("focusin", (e) => {
        if (
            e.target.closest(
                ".tox-tinymce-aux, .moxman-window, .tam-assetmanager-root"
            ) !== null
        ) {
            e.stopImmediatePropagation();
        }
    });

    $(".form-check").on("click", function () {
        $(".form-check").removeClass("item-active");
        $(this).addClass("item-active");
    });

    $(".lesson-item").on("click", function () {
        // hide sidebar
        hideSidebar();

        var lessonId = $(this).attr("data-lesson-id");
        var chapterId = $(this).attr("data-chapter-id");
        var courseId = $(this).attr("data-course-id");
        var type = $(this).attr("data-type");

        $.ajax({
            method: "POST",
            url: base_url + "/student/learning/get-file-info",
            data: {
                _token: csrf_token,
                lessonId: lessonId,
                chapterId: chapterId,
                courseId: courseId,
                type: type,
            },
            beforeSend: function () {
                $(".video-payer").html(placeholder);
            },
            success: function (data) {
                // set lesson id on meta
                $("meta[name='lesson-id']").attr("content", data.file_info.id);
                let playerHtml;
                const { file_info } = data;

                if (file_info.file_type != 'video' && file_info.storage != 'iframe' && file_info.type == 'lesson') {
                    if (file_info.storage == 'upload') {
                        playerHtml = `<div class="resource-file">
                        <div class="file-info">
                            <div class="text-center">
                                <img src="/uploads/website-images/resource-file.png" alt="">
                                <h6>Resource</h6>
                                <p>File Type: ${file_info.file_type}</p>
                                <p>Click on the download button for download the file</p>
                                <form action="/student/learning/resource-download/${file_info.id}" method="get" class="download-form">
                                    <button type="submit" class="btn btn-primary">Download</button>
                                </form>
                            </div>
                        </div>
                    </div>`
                    } else if(file_info.storage = 'facebook'){
                        playerHtml = `<div class="resource-file">
                        <div class="file-info">
                            <div class="text-center">
                                <img src="https://cdn-icons-png.flaticon.com/512/4406/4406124.png" alt="">
                                <h6>Play On Facebook</h6>
                                <p>File Type: ${file_info.file_type}</p>
                                <p>Click on the open button for check out the file</p>
                                <a href="${file_info.file_path}" target="_blank" class="btn btn-primary">Play</a>
                            </div>
                        </div>
                    </div>`
                    } else {
                        playerHtml = `<div class="resource-file">
                        <div class="file-info">
                            <div class="text-center">
                                <img src="/uploads/website-images/resource-file.png" alt="">
                                <h6>Resource</h6>
                                <p>File Type: ${file_info.file_type}</p>
                                <p>Click on the open button for check out the file</p>
                                <a href="${file_info.file_path}" target="_blank" class="btn btn-primary">Open</a>
                            </div>
                        </div>
                    </div>`
                    }
                } else if (file_info.storage == 'youtube' && file_info.type == 'lesson') {
                    playerHtml = `<video id="vid1" class="video-js vjs-default-skin" controls  width="640" height="264"
                        data-setup='{ "techOrder": ["youtube"], "sources": [{ "type": "video/youtube", "src": "${file_info.file_path}"}] }'>
                        </video>`;
                } else if (file_info.storage == 'vimeo' && file_info.type == 'lesson') {
                    playerHtml = `<video id="vid1" class="video-js vjs-default-skin" controls  width="640" height="264"
                        data-setup='{ "techOrder": ["vimeo"], "sources": [{ "type": "video/vimeo", "src": "${file_info.file_path}"}] }'>
                        </video>`;
                } else if ((file_info.storage == 'upload' || file_info.storage == 'external_link') && file_info.type == 'lesson') {
                    let isM3U8 = file_info.file_path.endsWith('.m3u8');
                    let videoType = isM3U8 ? 'application/x-mpegURL' : 'video/mp4';
                    playerHtml = `<video id="vid1" class="video-js vjs-default-skin" controls  width="640" height="264"  data-setup='{ "sources": [{ "type": "${videoType}", "src": "${file_info.file_path}"}] }'></video>`;
                } else if (file_info.storage == 'google_drive' && file_info.type == 'lesson') {
                    playerHtml = `<iframe class="iframe-video" src="https://drive.google.com/file/d/${extractGoogleDriveVideoId(file_info.file_path)}/preview" width="640" height="680"  frameborder="0"  allowfullscreen></iframe>`
                } else if (file_info.type == 'document' && file_info.file_type != 'txt') {
                    playerHtml = data.view;
                } else if (file_info.storage == 'iframe' || file_info.type == 'document') {
                    playerHtml = `<iframe class="iframe-video" src="${file_info.type == 'document' ? base_url + file_info.file_path : file_info.file_path}" frameborder="0" allowfullscreen></iframe>`
                } else if (file_info.type == 'quiz') {
                    playerHtml = `<div class="resource-file">
                    <div class="file-info">
                        <div class="text-center">
                            <img src="/uploads/website-images/quiz.png" alt="">
                            <h6 class="mt-2">${file_info.title}</h6>
                            <p>Please go to quiz page for mor information</p>
                            <a href="/student/learning/quiz/${file_info.id}" class="btn btn-primary">Start Quiz</a>
                        </div>
                    </div>
                </div>`
                }

                window.onload = function() {
                    const videoElement = document.querySelector('video');
                    if (videoElement) {
                      videoElement.autoplay = false;
                    }
                  };
                  
            

                if (file_info.type === 'liveClass' && file_info) {
                    const startDateTime = `${file_info.start_date}T${file_info.start_time}Z`;
                    const targetTime = new Date(startDateTime).getTime();

                    console.log("Start DateTime:", startDateTime); // Check the date format
                    console.log("Target Time (ms):", targetTime); // Verify it is not NaN


                    function updateCountdown() {
                        const countdownElement = document.getElementById("countdown");

                        if (!countdownElement) {
                            console.warn("Countdown element not found");
                            clearInterval(countdownInterval);
                            return;
                        }

                        const now = new Date().getTime();
                        const distance = targetTime - now;

                        // Ensure distance is positive
                        if (distance >= 0) {
                            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                            // Update the countdown display
                            countdownElement.innerHTML = `
                                <span>${days}<span class="time-unit">d</span></span>
                                <span>${hours}<span class="time-unit">h</span></span>
                                <span>${minutes}<span class="time-unit">m</span></span>
                                <span>${seconds}<span class="time-unit">s</span></span>
                            `;
                        } else {
                            clearInterval(countdownInterval);
                            countdownElement.innerHTML = "Class started";
                        }
                    }

                    // Set countdown interval to update every second
                    const countdownInterval = setInterval(updateCountdown, 1000);

                    playerHtml = `
                        <div class="resource-file">
                            <div class="file-info">
                                <div class="text-center">
                                    <div class="countdown-container">
                                        <div id="countdown" class="countdown-timer"></div>
                                    </div>
                                    <img src="https://i.pinimg.com/736x/c1/39/d3/c139d34d479a53a776f874cc718a3881.jpg" alt="">
                                    <h6 class="mt-2">${file_info.title}</h6>
                                    <p>${file_info.description}</p>
                                    <h5>
                                        ${file_info.status !== "Running"
                            ? file_info.status
                            : `<a href="/student/join-meeting/${file_info.attendeePW}/${file_info.meetingID}" class="btn btn-primary">Join Live Class</a>`
                        }
                                    </h5>
                                </div>
                            </div>
                        </div>`;
                }


                // Resetting any existing player instance
                if (videojs.getPlayers()["vid1"]) {
                    videojs.getPlayers()["vid1"].dispose();
                }

                $(".video-payer").html(playerHtml);

                // Initializing the player
                if (document.getElementById("vid1")) {
                    videojs("vid1").ready(function () {
                        this.play();
                    });
                }

                // set lecture description
                $(".about-lecture").html(
                    file_info.description || "No Description"
                );

                // load qna's
                fetchQuestions(courseId, lessonId, 1, true);
            },
            error: function (xhr, status, error) { },
        });
    });

    $(".lesson-completed-checkbox").on("click", function () {
        let lessonId = $(this).attr("data-lesson-id");
        let type = $(this).attr("data-type");
        let checked = $(this).is(":checked") ? 1 : 0;
        $.ajax({
            method: "POST",
            url: base_url + "/student/learning/make-lesson-complete",
            data: {
                _token: csrf_token,
                lessonId: lessonId,
                status: checked,
                type: type,
            },
            success: function (data) {
                if (data.status == "success") {
                    toastr.success(data.message);
                } else if (data.status == "error") {
                    toastr.error(data.message);
                }
            },
            error: function (xhr, status, error) {
                let errors = xhr.responseJSON.errors;
                $.each(errors, function (key, value) {
                    toastr.error(value);
                });
            },
        });
    });

    // Course video button for small devices
    $(".wsus__course_header_btn").on("click", function () {
        $(".wsus__course_sidebar").addClass("show");
    });

    $(".wsus__course_sidebar_btn").on("click", function () {
        $(".wsus__course_sidebar").removeClass("show");
    });
});
