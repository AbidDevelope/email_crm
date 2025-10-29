@extends('users.layouts.master')
@section('content')
     <div class="content-wrapper">
          <div class="content">

            <!-- Products Inventory -->
            <div class="card card-default">
              <div class="card-header">
                <h2>Edit Lead</h2>


              </div>
               <!-- Custom Styles -->
                <div class="card card-default">

                  <div class="card-body">
                    <div class="collapse" id="collapse-custom-input">
                      <pre class="language-html mb-4"></pre>
                    </div>
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('lead.update', $lead->id) }}" method="POST">
                      @csrf
                      <div class="row">
                    
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label for="name">Name<span class="text-danger"> *</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Name" value="{{ $lead->name }}" />
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                          </div>
                        </div>
                    
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label for="email">Email<span class="text-danger"> *</span></label>
                            <input type="text" name="email" class="form-control" placeholder="Enter Email" value="{{ $lead->email }}" />
                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                          </div>
                        </div>
                    
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label for="mobile">Mobile<span class="text-danger"> *</span></label>
                            <input type="text" name="mobile" class="form-control" placeholder="Enter Mobile" value="{{ $lead->mobile }}" />
                            @error('mobile') <span class="text-danger">{{ $message }}</span> @enderror
                          </div>
                        </div>
                    
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label for="follow_up_date">Follow Up Date<span class="text-danger"> *</span></label>
                            <input type="date" name="last_followup_sent_at" class="form-control" value="{{ \Carbon\Carbon::parse($lead->last_followup_sent_at)->format('Y-m-d') }}" />
                            @error('last_followup_sent_at') <span class="text-danger">{{ $message }}</span> @enderror
                          </div>
                        </div>
                         <div class="col-sm-6">
                          <div class="form-group">
                            <label for="name">Country<span class="text-danger"> *</span></label>
                            <select class="form-control" name="country">
                              <option value="">--select country--</option>
                             <option value="India" {{ $lead->country == 'India' ? 'selected' : '' }}>India</option>
                             <option value="USA" {{ $lead->country == 'USA' ? 'selected' : '' }}>USA</option>
                            </select>
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                          </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                              <label for="status">Lead Status<span class="text-danger"> *</span></label>
                              <select name="status" class="form-control">
                                <option value="">-- Select Status --</option>
                                <option value="abstract" {{ $lead->status == 'abstract' ? 'selected' : '' }}>Abstract Follow-up Pending</option>
                                <option value="registration" {{ $lead->status == 'registration' ? 'selected' : '' }}>Registration Pending</option>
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