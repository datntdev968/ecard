<div class="sidebar-collapse">
    <ul class="nav metismenu" id="side-menu">
        <li class="nav-header">
            <div class="dropdown profile-element text-center">
                <span>
                    <img alt="image" class="img-circle avatar-small"
                        src="{{ showImage(auth()->guard('admin')->user()->avatar) }}" />
                </span>

                <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                    <span class="clear">
                        <span class="block m-t-xs">
                            <strong class="font-bold">
                                {{ auth()->guard('admin')->user()->full_name }}
                                <span class="text-muted text-xs">
                                    <b class="caret"></b>
                                </span>
                            </strong>
                        </span>

                    </span>
                </a>

                <ul class="dropdown-menu animated fadeInRight m-t-xs">
                    {{-- <li><a href="profile.html">Profile</a></li>
                    <li><a href="contacts.html">Contacts</a></li>
                    <li><a href="mailbox.html">Mailbox</a></li> --}}
                    <li class="divider"></li>
                    <li><a href="{{ route('admin.logout') }}">Logout</a></li>
                </ul>
            </div>
            <div class="logo-element">
                IN+
            </div>
        </li>

        <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ url('admin') }}">
                <i class="fa fa-th-large"></i>
                <span class="nav-label">Tổng quan</span>
            </a>
        </li>

        <li class="{{ request()->routeIs('admin.users.index') ? 'active' : '' }}">
            <a href="{{ route('admin.users.index') }}">
                <i class="fa fa-users"></i>
                <span class="nav-label">Quản lý tài khoản</span>
            </a>
        </li>

    </ul>

</div>
