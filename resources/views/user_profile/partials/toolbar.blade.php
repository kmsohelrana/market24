<div class="d-none d-lg-flex justify-content-between align-items-center pt-lg-3 pb-4 pb-lg-5 mb-lg-3">
{{--    <h6 class="font-size-base text-light mb-0">Update your profile details below:</h6>--}}

    {{--                    <a class="btn btn-primary btn-sm" href=""><i class="czi-sign-out mr-2"></i>Sign out</a>--}}

    <a class="btn btn-primary btn-sm" href="{{ route('admin.logout') }}"
       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">Sign out

    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>
