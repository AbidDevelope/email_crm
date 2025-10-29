@extends('users.layouts.master')
@section('content')
     <div class="content-wrapper">
          <div class="content">

            <!-- Products Inventory -->
            <div class="card card-default">
              <div class="card-header">
                <h2>Manage Email Templates</h2>

                <a
                  class="btn btn-success"
                  href="{{ route('create_email_template') }}"
                ><i class="mdi mdi-plus-outline icon">add</i>
                </a>
              </div>
              <div class="card-body">
                <div class="collapse" id="collapse-data-tables">
                  <pre class="language-html mb-4">

            </pre>
                </div>
                <table
                  id="productsTable"
                  class="table table-hover table-product"
                  style="width: 100%"
                >
                  <thead>
                  <tr>
                    <th>Sr No</th>
                    <th>Follow-up Number</th>
                    <th>subject</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                   @foreach($emailTemplates as $index => $emailTemplate)
                      <tr>
                          <td>{{ $index+1 }}</td>
                          <td>{{ $emailTemplate->followup_number }}</td>
                           <td>{!! $emailTemplate->subject !!}</td>
                           
                           <?php
                             $status = strtolower($emailTemplate->status)
                           ?>
                           @if($status === 'abstract')
                             <td class="badge badge-warning mt-2">{{ $emailTemplate->status }}</td>
                           @elseif($status === 'registration')
                            <td class="badge badge-success mt-2">{{ $emailTemplate->status }}</td>
                           @endif
                            <td>
                        <div class="dropdown">
                          <a class="dropdown-toggle icon-burger-mini" href="#" role="button"
                             id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true"
                             aria-expanded="false" data-display="static">
                          </a>
                          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLink">
                            <a class="dropdown-item" href="{{ route('emailTemplate.view', $emailTemplate->id) }}">View</a>
                            <a class="dropdown-item" href="{{ route('emailTemplate.edit', $emailTemplate->id) }}">Edit</a>
                            <a class="dropdown-item" href="{{ route('emailTemplate.delete', $emailTemplate->id) }}">Delete</a>
                          </div>
                        </div>
                      </td>
                      </tr>
                   @endforeach
                </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
@endsection