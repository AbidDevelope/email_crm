 <aside class="left-sidebar sidebar-dark" id="left-sidebar">
     <div id="sidebar" class="sidebar sidebar-with-footer">
         <!-- Aplication Brand -->
         <div class="app-brand">
             <a href="{{ route('user.dashboard') }}">
                 {{-- <img src="{{ asset('assets/admin/images/logo.png') }}" alt="Mono"> --}}
             </a>
         </div>
         <!-- begin sidebar scrollbar -->
         <div class="sidebar-left" data-simplebar style="height: 100%;">
             <!-- sidebar menu -->
             <ul class="nav sidebar-inner" id="sidebar-menu">

                 <li class="active">
                     <a class="sidenav-item-link" href="{{ route('user.dashboard') }}">
                         <i class="mdi mdi-briefcase-account-outline"></i>
                         <span class="nav-text">Dashboard</span>
                     </a>
                 </li>

                 <li class="section-title">
                     Pages
                 </li>

                 <li class="has-sub">
                     <a class="sidenav-item-link" href="{{ route('connect.gmail') }}"
                         aria-expanded="false" aria-controls="users">
                         <i class="mdi mdi-image-filter-none"></i>
                         <span class="nav-text">Gmail</span>
                     </a>
                 </li>
                 
                 <li  class="has-sub" >
                    <a class="sidenav-item-link" href="javascript:void(0)" data-toggle="collapse" data-target="#email"
                      aria-expanded="false" aria-controls="email">
                      <i class="mdi mdi-email"></i>
                      <span class="nav-text">Lead</span> <b class="caret"></b>
                    </a>
                    <ul  class="collapse"  id="email"
                      data-parent="#sidebar-menu">
                      <div class="sub-menu">
                        
                        
                          
                            <li >
                              <a class="sidenav-item-link" href="{{ route('abstract.index') }}">
                                <span class="nav-text">Abstract</span>
                                
                              </a>
                            </li>
 
                          
                            <li >
                              <a class="sidenav-item-link" href="{{ route('register.index') }}">
                                <span class="nav-text">Register</span>
                                
                              </a>
                            </li>
                        
                      </div>
                    </ul>
                  </li>
                  <li  class="has-sub" >
                    <a class="sidenav-item-link" href="javascript:void(0)" data-toggle="collapse" data-target="#templates"
                      aria-expanded="false" aria-controls="email">
                      <i class="mdi mdi-email"></i>
                      <span class="nav-text">Email Templates</span> <b class="caret"></b>
                    </a>
                    <ul  class="collapse"  id="templates"
                      data-parent="#sidebar-menu">
                      <div class="sub-menu">
                        
                            <li >
                              <a class="sidenav-item-link" href="{{ route('abstract.templates') }}">
                                <span class="nav-text">Abstract Template</span>
                                
                              </a>
                            </li>
 
                          
                            <li >
                              <a class="sidenav-item-link" href="{{ route('register.templates') }}">
                                <span class="nav-text">Register Templates</span>
                                
                              </a>
                            </li>
                        
                      </div>
                    </ul>
                  </li>
             </ul>

         </div>

         <div class="sidebar-footer">
             <div class="sidebar-footer-content">
                 <ul class="d-flex">
                     <li>
                         <a href="user-account-settings.html" data-toggle="tooltip" title="Profile settings"><i
                                 class="mdi mdi-settings"></i></a>
                     </li>
                     <li>
                         <a href="#" data-toggle="tooltip" title="No chat messages"><i
                                 class="mdi mdi-chat-processing"></i></a>
                     </li>
                 </ul>
             </div>
         </div>
     </div>
 </aside>
