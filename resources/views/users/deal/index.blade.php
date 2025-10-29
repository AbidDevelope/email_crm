@extends('users.layouts.master')
@section('content')
     <div class="content-wrapper">
          <div class="content">

            <!-- Products Inventory -->
            <div class="card card-default">
              <div class="card-header">
                <h2>Manage Deals</h2>

                <a
                  class="btn btn-success"
                  href="#"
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
                      <th>Name</th>
                      <th>Subject</th>
                      <th>Stage</th>
                      <th>Follow Up Date</th>
                      <th>Users</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1</td>
                      <td>Swagger</td>
                      <td>27</td>
                      <td>1</td>
                      <td>4</td>
                      <td>18</td>
                      <td>
                        <div class="dropdown">
                          <a
                            class="dropdown-toggle icon-burger-mini"
                            href="#"
                            role="button"
                            id="dropdownMenuLink"
                            data-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                            data-display="static"
                          >
                          </a>

                          <div
                            class="dropdown-menu dropdown-menu-right"
                            aria-labelledby="dropdownMenuLink"
                          >
                            <a class="dropdown-item" href="#">Action</a>
                            <a class="dropdown-item" href="#">Another action</a>
                            <a class="dropdown-item" href="#"
                              >Something else here</a
                            >
                          </div>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
@endsection