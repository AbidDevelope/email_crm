@extends('users.layouts.master')
@section('content')
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <div class="content-wrapper">
        <div class="content">

            <!-- Products Inventory -->
            <div class="card card-default">
                <div class="card-header">
                    <h2>Edit Email Template</h2>
                </div>
                <!-- Custom Styles -->
                <div class="card card-default">

                    <div class="card-body">
                        <div class="collapse" id="collapse-custom-input">
                            <pre class="language-html mb-4"></pre>
                        </div>
                        <form action="{{ route('email_template.update', $emailTemplate->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                               <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="name">Status</label>
                                        <select name="status" class="form-control">
                                            <option value="">Select Status</option>
                                            <option value="abstract"
                                                {{ $emailTemplate->status == 'abstract' ? 'selected' : '' }}>Abstract
                                            </option>
                                            <option value="registration"
                                                {{ $emailTemplate->status == 'registration' ? 'selected' : '' }}>
                                                Registration</option>
                                        </select>
                                        @error('status')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="followup_number">Follow-up Number <span
                                                class="text-danger">*</span></label>
                                        <input type="number" name="followup_number" class="form-control"
                                            value="{{ $emailTemplate->followup_number }}">
                                        @error('followup_number')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="title">Email Subject <span class="text-danger">*</span></label>
                                        <input type="text" name="subject" class="form-control"
                                            value="{{ $emailTemplate->subject }}">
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
                                        <label for="body">Body<span class="text-danger"> *</span></label>
                                        <textarea name="body" id="editor" class="form-control" rows="6">{{ $emailTemplate->body }}</textarea>
                                        @error('body')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>


                            </div>

                            <div class="form-footer pt-5 border-top">
                                <button type="submit" class="btn btn-primary btn-pill">Submit</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
