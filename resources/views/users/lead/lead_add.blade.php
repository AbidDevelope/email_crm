@extends('users.layouts.master')
@section('content')
     <div class="content-wrapper">
          <div class="content">

            <!-- Products Inventory -->
            <div class="card card-default">
              <div class="card-header">
                <h2>Add Lead</h2>
                @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

              </div>
               <!-- Custom Styles -->
                <div class="card card-default">

                  <div class="card-body">
                    <div class="collapse" id="collapse-custom-input">
                      <pre class="language-html mb-4"></pre>
                    </div>
                    <form action="{{ route('create.lead') }}" method="POST">
                      @csrf
                      <div class="row">
              
                        
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label for="name">Name<span class="text-danger"> *</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Name" value="{{ old('name') }}" />
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                          </div>
                        </div>
                    
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label for="email">Email<span class="text-danger"> *</span></label>
                            <input type="text" name="email" class="form-control" placeholder="Enter Email" value="{{ old('email') }}" />
                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                          </div>
                        </div>
                    
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label for="mobile">Mobile</label>
                            <input type="text" name="mobile" class="form-control" placeholder="Enter Mobile" value="{{ old('mobile') }}" />
                            @error('mobile') <span class="text-danger">{{ $message }}</span> @enderror
                          </div>
                        </div>
                    
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label for="follow_up_date">Follow Up Date<span class="text-danger"> *</span></label>
                            <input type="date" name="last_followup_sent_at" class="form-control" value="{{ old('last_followup_sent_at') }}" />
                            @error('last_followup_sent_at') <span class="text-danger">{{ $message }}</span> @enderror
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label for="name">Country<span class="text-danger"> *</span></label>
                            <select class="form-control" name="country">
                              <option value="">--select country--</option>
                             <option value="India">India</option>
                             <option value="USA">USA</option>
                            </select>
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                          </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                              <label for="status">Lead Status<span class="text-danger"> *</span></label>
                              <select name="status" class="form-control">
                                <option value="">-- Select Status --</option>
                                <option value="abstract" {{ old('status') == 'abstract' ? 'selected' : '' }}>Abstract Follow-up Pending</option>
                                <option value="registration" {{ old('status') == 'registration' ? 'selected' : '' }}>Registration Pending</option>
                              </select>
                              @error('status') <span class="text-danger">{{ $message }}</span> @enderror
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
@endsection