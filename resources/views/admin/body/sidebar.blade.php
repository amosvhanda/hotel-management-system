<div class="sidebar-wrapper" data-simplebar="true">
    @php($brand = App\Models\SiteSetting::current())
    <div class="sidebar-header">
        <a href="{{ route('admin.dashboard') }}" class="hms-brand" title="{{ $brand->name }} admin">
            <img class="hms-brand-mark" src="{{ $brand->logo_url }}" alt="{{ $brand->name }}">
            <span class="hms-brand-full">
                @if ($brand->logo_light_url)
                    <img src="{{ $brand->logo_light_url }}" class="hms-brand-logo" alt="{{ $brand->name }}">
                @elseif ($brand->logo_url)
                    <span class="hms-brand-chip"><img src="{{ $brand->logo_url }}" class="hms-brand-logo" alt="{{ $brand->name }}"></span>
                @else
                    <span class="logo-text">{{ \Illuminate\Support\Str::limit($brand->name, 18) }}</span>
                @endif
            </span>
        </a>
        <button type="button" class="toggle-icon hms-collapse ms-auto" title="Collapse menu" aria-label="Collapse menu"><i class='bx bx-chevrons-left'></i></button>
    </div>

    <ul class="metismenu" id="menu">
        <li>
            <a href="{{ route('admin.dashboard') }}">
                <div class="parent-icon"><i class='bx bx-grid-alt'></i></div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>
        <li>
            <a href="{{ route('home') }}" target="_blank" rel="noopener">
                <div class="parent-icon"><i class='bx bx-link-external'></i></div>
                <div class="menu-title">View website</div>
            </a>
        </li>

        <li class="menu-label">Front desk</li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-calendar"></i></div>
                <div class="menu-title">Bookings</div>
            </a>
            <ul>
                <li><a href="{{ route('booking.list') }}"><i class='bx bx-radio-circle'></i>All bookings</a></li>
                <li><a href="{{ route('add.room.list') }}"><i class='bx bx-radio-circle'></i>New booking</a></li>
            </ul>
        </li>
        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-bed"></i></div>
                <div class="menu-title">Rooms</div>
            </a>
            <ul>
                <li><a href="{{ route('view.room.list') }}"><i class='bx bx-radio-circle'></i>Room inventory</a></li>
                <li><a href="{{ route('room.type.list') }}"><i class='bx bx-radio-circle'></i>Room types</a></li>
            </ul>
        </li>
        @if(Auth::user()->can('bookarea.menu'))
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-calendar-check"></i></div>
                <div class="menu-title">Book area</div>
            </a>
            <ul>
                @if(Auth::user()->can('update.bookarea'))
                <li><a href="{{ route('book.area') }}"><i class='bx bx-radio-circle'></i>Edit book area</a></li>
                @endif
            </ul>
        </li>
        @endif

        <li class="menu-label">Website</li>

        @if(Auth::user()->can('team.menu'))
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-group"></i></div>
                <div class="menu-title">Team</div>
            </a>
            <ul>
                @if(Auth::user()->can('team.all'))
                <li><a href="{{ route('all.team') }}"><i class='bx bx-radio-circle'></i>All team</a></li>
                @endif
                @if(Auth::user()->can('team.add'))
                <li><a href="{{ route('add.team') }}"><i class='bx bx-radio-circle'></i>Add team member</a></li>
                @endif
            </ul>
        </li>
        @endif

        @if(Auth::user()->can('service.menu'))
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-concierge"></i></div>
                <div class="menu-title">Services</div>
            </a>
            <ul>
                @can('service.all')
                <li><a href="{{ route('all.service') }}"><i class='bx bx-radio-circle'></i>All services</a></li>
                @endcan
                @can('service.add')
                <li><a href="{{ route('add.service') }}"><i class='bx bx-radio-circle'></i>Add service</a></li>
                @endcan
            </ul>
        </li>
        @endif

        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-images"></i></div>
                <div class="menu-title">Gallery</div>
            </a>
            <ul>
                <li><a href="{{ route('all.gallery') }}"><i class='bx bx-radio-circle'></i>All photos</a></li>
            </ul>
        </li>

        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-message-square-detail"></i></div>
                <div class="menu-title">Testimonials</div>
            </a>
            <ul>
                <li><a href="{{ route('all.testimonial') }}"><i class='bx bx-radio-circle'></i>All testimonials</a></li>
                <li><a href="{{ route('add.testimonial') }}"><i class='bx bx-radio-circle'></i>Add testimonial</a></li>
            </ul>
        </li>

        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-help-circle"></i></div>
                <div class="menu-title">FAQ</div>
            </a>
            <ul>
                <li><a href="{{ route('all.faq') }}"><i class='bx bx-radio-circle'></i>All questions</a></li>
                <li><a href="{{ route('add.faq') }}"><i class='bx bx-radio-circle'></i>Add question</a></li>
            </ul>
        </li>

        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-news"></i></div>
                <div class="menu-title">Blog</div>
            </a>
            <ul>
                <li><a href="{{ route('blog.category') }}"><i class='bx bx-radio-circle'></i>Categories</a></li>
                <li><a href="{{ route('all.blog.post') }}"><i class='bx bx-radio-circle'></i>All posts</a></li>
            </ul>
        </li>

        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-comment-detail"></i></div>
                <div class="menu-title">Reviews &amp; comments</div>
            </a>
            <ul>
                <li><a href="{{ route('all.comment') }}"><i class='bx bx-radio-circle'></i>Blog comments</a></li>
                @php($pendingReviews = \App\Models\Review::where('status', 0)->count())
                <li>
                    <a href="{{ route('all.reviews', $pendingReviews ? ['status' => 'pending'] : []) }}">
                        <i class='bx bx-radio-circle'></i>Guest reviews
                        @if ($pendingReviews)<span class="badge bg-warning text-dark ms-1">{{ $pendingReviews }}</span>@endif
                    </a>
                </li>
            </ul>
        </li>

        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-envelope"></i></div>
                <div class="menu-title">Contact</div>
            </a>
            <ul>
                <li><a href="{{ route('contact.message') }}"><i class='bx bx-radio-circle'></i>Messages</a></li>
            </ul>
        </li>

        <li class="menu-label">Insights</li>

        <li>
            <a href="{{ route('booking.report') }}">
                <div class="parent-icon"><i class="bx bx-bar-chart-alt-2"></i></div>
                <div class="menu-title">Booking report</div>
            </a>
        </li>

        <li class="menu-label">Settings</li>

        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-cog"></i></div>
                <div class="menu-title">Hotel settings</div>
            </a>
            <ul>
                <li><a href="{{ route('site.setting') }}"><i class='bx bx-radio-circle'></i>Site details</a></li>
                <li><a href="{{ route('theme.setting') }}"><i class='bx bx-radio-circle'></i>Brand colours</a></li>
                <li><a href="{{ route('homepage.setting') }}"><i class='bx bx-radio-circle'></i>Homepage</a></li>
                <li><a href="{{ route('smtp.setting') }}"><i class='bx bx-radio-circle'></i>Email (SMTP)</a></li>
                <li><a href="{{ route('guest.messages') }}"><i class='bx bx-radio-circle'></i>Guest messages</a></li>
                <li><a href="{{ route('system.messages') }}"><i class='bx bx-radio-circle'></i>Message log</a></li>
            </ul>
        </li>

        <li class="menu-label">Access</li>

        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-shield-quarter"></i></div>
                <div class="menu-title">Roles &amp; permissions</div>
            </a>
            <ul>
                <li><a href="{{ route('all.permission') }}"><i class='bx bx-radio-circle'></i>Permissions</a></li>
                <li><a href="{{ route('all.roles') }}"><i class='bx bx-radio-circle'></i>Roles</a></li>
                <li><a href="{{ route('add.roles.permission') }}"><i class='bx bx-radio-circle'></i>Assign permissions</a></li>
                <li><a href="{{ route('all.roles.permission') }}"><i class='bx bx-radio-circle'></i>Role matrix</a></li>
            </ul>
        </li>

        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class="bx bx-user-circle"></i></div>
                <div class="menu-title">Staff</div>
            </a>
            <ul>
                <li><a href="{{ route('all.admin') }}"><i class='bx bx-radio-circle'></i>All staff</a></li>
                <li><a href="{{ route('add.admin') }}"><i class='bx bx-radio-circle'></i>Add staff</a></li>
            </ul>
        </li>

        <li>
            <a href="mailto:{{ $brand->email }}">
                <div class="parent-icon"><i class="bx bx-support"></i></div>
                <div class="menu-title">Support</div>
            </a>
        </li>
    </ul>
</div>
