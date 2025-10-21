<div class="modal-header">
    <h6 class="modal-title fs-5" id="">{{ __('Add Live Class') }}</h6>
  </div>
  
  <div class="">
      <form action="{{ route('admin.course-chapter.lesson.liveClass.update') }}" method="POST" class="add_lesson_form instructor__profile-form">
          @csrf
          <input type="hidden" name="course_id" value="{{ $courseId }}">
        <input type="hidden" name="chapter_item_id" value="{{ $chapterItem->id }}">
        <input type="hidden" name="type" value="{{ $chapterItem->type }}">
        <input type="hidden" name="id" value="{{$chapterItem->liveClass->id}}">
  
          <div class="">
              <div class="form-grp">
                  <label for="chapter">{{ __('Chapter') }} <code>*</code></label>
                  <select name="chapter" id="chapter" class="chapter form-control">
                      <option value="">{{ __('Select') }}</option>
                      @foreach ($chapters as $chapter)
                      <option @selected($chapterItem->chapter_id == $chapter->id) value="{{ $chapter->id }}">{{ $chapter->title }}</option>
                      @endforeach
                  </select>
              </div>
          </div>
  
         
              <div class="form-grp">
                  <label for="title">{{ __('Title') }} <code>*</code></label>
                  <input id="title" name="title" type="text" value="{{ $chapterItem->liveClass->title }}" class="form-control">
              </div>
     
  
          <div class="row">
              <div class="col-md-6">
                  <div class="form-grp">
                      <label for="start_date">{{ __('Start Date') }} <code>*</code></label>
                      <input id="start_date" name="start_date" type="date" value="{{$chapterItem->liveClass->start_date}}" class="form-control">
                  </div>
              </div>
              <div class="col-md-6">
                  <div class="form-grp">
                      <label for="start_time">{{ __('Start Time') }} <code>*</code></label>
                      <input id="start_time" name="start_time" type="time" value="{{$chapterItem->liveClass->start_time}}" class="form-control">
                  </div>
              </div>
          </div>

          <div class="form-grp">
            <label for="description">{{ __('Description') }} <code>Optional</code></label>
            <textarea name="description" id="description" cols="30" class="form-control">{{$chapterItem->liveClass->description}}</textarea>
        </div>

          <div class="modal-footer">
              <button type="submit" class="btn btn-primary submit-btn" >{{ __('Update') }}</button>
          </div>
      </form>
  </div>
  
  