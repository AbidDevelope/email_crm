@extends('users.layouts.master')
@section('content')
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<div class="content-wrapper">
  <div class="content">
    <div class="card card-default">
      <div class="card-header">
        <h2>Create Email Template</h2>
      </div>
      <div class="card-body">
        <form action="{{ route('create.email_template') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="row">
               <div class="col-sm-6">
              <div class="form-group">
                <label for="status">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-control">
                  <option value="">Select Status</option>
                  <option value="abstract" {{ old('status') == 'abstract' ? 'selected' : '' }}>Abstract</option>
                  <option value="registration" {{ old('status') == 'registration' ? 'selected' : '' }}>Registration</option>
                </select>
                @error('status')
                  <span class="text-danger">{{ $message }}</span>
                @enderror
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group">
                <label for="followup_number">Follow-up Number <span class="text-danger">*</span></label>
                <input type="number" name="followup_number" class="form-control" value="{{ old('followup_number') }}">
                @error('followup_number')
                  <span class="text-danger">{{ $message }}</span>
                @enderror
              </div>
            </div>

            <div class="col-sm-6">
              <div class="form-group">
                <label for="title">Email Subject <span class="text-danger">*</span></label>
                <input type="text" name="subject" class="form-control" value="{{ old('subject') }}">
                @error('subject')
                  <span class="text-danger">{{ $message }}</span>
                @enderror
              </div>
            </div>
            
            <div class="col-sm-6">
              <div class="form-group">
                <label for="title">Attachment </label>
                <input type="file" name="attachment" class="form-control" value="{{ old('attachment') }}">
                @error('subject')
                  <span class="text-danger">{{ $message }}</span>
                @enderror
              </div>
            </div>
         

            <div class="col-sm-12">
              <div class="form-group">
                <label for="body">Email Body <span class="text-danger">*</span></label>
                <textarea name="body" id="editor" class="form-control">{{ old('body') }}</textarea>


                @error('body')
                  <span class="text-danger">{{ $message }}</span>
                @enderror
              </div>
            </div>

            
          </div>

          <button type="submit" class="btn btn-primary mt-3">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .then(editor => {
            // ✅ Set the editable area height
            editor.ui.view.editable.element.style.minHeight = '300px'; // or '400px'
        })
        .catch(error => {
            console.error(error);
        });
</script>

@endsection