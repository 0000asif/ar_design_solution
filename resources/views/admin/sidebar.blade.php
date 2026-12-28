<!-- BEGIN: Sidebar-->
<div class="page-sidebar custom-scroll" id="sidebar">
    <div class="sidebar-header"><a class="sidebar-brand" href="{{ URL::to('dashboard')}}">ADMIN</a><a
            class="sidebar-brand-mini" href="{{ route('dashboard') }}">AJ</a><span class="sidebar-points"><span
                class="badge badge-success badge-point mr-2"></span><span
                class="badge badge-danger badge-point mr-2"></span><span
                class="badge badge-warning badge-point"></span></span></div>
    <ul class="sidebar-menu metismenu">
        <li class="heading"><span>DASHBOARDS</span></li>
        <li class="mm-active"><a href="{{ URL::to('/dashboard') }}">
                <i class="sidebar-item-icon ft-home"></i><span class="nav-label">Dashboards</span></a>
        </li>
        {{-- <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Form</span><i
                    class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ URL::to('newform') }}">New Form</a></li>
                <li><a href="{{ URL::to('datatables') }}">Datatable</a></li>
            </ul>
        </li> --}}
        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Services</span><i
                    class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ Route('service.index') }}">Services</a></li>
                <li><a href="{{ route('service.create') }}">Create Service</a></li>
            </ul>
        </li>
        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Manual JDS
                </span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('hero.index', ['type' => 'jds']) }}">Hero Section</a></li>
                <li><a href="{{ route('pricing.index', ['type' => 'jds']) }}">Pricing Section</a></li>
                <li><a href="{{route('requirement.index', ['type' => 'jds']) }}">Required Section</a></li>
                <li><a href="{{ route('faq.index', ['type' => 'jds']) }}">FAQ Section</a></li>
            </ul>
        </li>


        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Manual JS
                </span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('hero.index', ['type' => 'js']) }}">Hero Section</a></li>
                <li><a href="{{ route('pricing.index', ['type' => 'js']) }}">Room By Room Pricing</a></li>
                <li><a href="{{ route('blockload', ['type' => 'js']) }}">Blockload Pricing</a></li>
                <li><a href="{{route('requirement.index', ['type' => 'js']) }}">Required Room By Room</a></li>
                <li><a href="{{route('blockload.requirement', ['type' => 'js']) }}">Required Blockload</a></li>
                <li><a href="{{ route('faq.index', ['type' => 'js']) }}">FAQ Section</a></li>
            </ul>
        </li>





        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Radiant design
                </span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('hero.index', ['type' => 'radiant']) }}">Hero Section</a></li>
                <li><a href="{{ route('pricing.index', ['type' => 'radiant']) }}">Pricing Section</a></li>
                <li><a href="{{route('requirement.index', ['type' => 'radiant']) }}">Required Section</a></li>
                <li><a href="{{ route('faq.index', ['type' => 'radiant']) }}">FAQ Section</a></li>
            </ul>
        </li>





        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Rescheck
                </span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('hero.index', ['type' => 'rescheck']) }}">Hero Section</a></li>
                <li><a href="{{ route('pricing.index', ['type' => 'rescheck']) }}">Pricing Section</a></li>
                <li><a href="{{route('requirement.index', ['type' => 'rescheck']) }}">Required Section</a></li>
                <li><a href="{{ route('faq.index', ['type' => 'rescheck']) }}">FAQ Section</a></li>
            </ul>
        </li>





        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Plumbing
                </span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('hero.index', ['type' => 'plumbing']) }}">Hero Section</a></li>
                <li><a href="{{ route('pricing.index', ['type' => 'plumbing']) }}">Pricing Section</a></li>
                <li><a href="{{route('requirement.index', ['type' => 'plumbing']) }}">Required Section</a></li>
                <li><a href="{{ route('faq.index', ['type' => 'plumbing']) }}">FAQ Section</a></li>
            </ul>
        </li>





        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Electrical
                </span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('hero.index', ['type' => 'electrical']) }}">Hero Section</a></li>
                <li><a href="{{ route('pricing.index', ['type' => 'electrical']) }}">Pricing Section</a></li>
                <li><a href="{{route('requirement.index', ['type' => 'electrical']) }}">Required Section</a></li>
                <li><a href="{{ route('faq.index', ['type' => 'electrical']) }}">FAQ Section</a></li>
            </ul>
        </li>





        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Architecture
                </span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('hero.index', ['type' => 'architecture']) }}">Hero Section</a></li>
                {{-- <li><a href="{{ route('pricing.index', ['type' => 'architecture']) }}">Pricing Section</a></li>
                <li><a href="{{route('requirement.index', ['type' => 'architecture']) }}">Required Section</a></li>
                <li><a href="{{ route('faq.index', ['type' => 'architecture']) }}">FAQ Section</a></li> --}}

                <li><a href="{{ route('categories.index') }}">Category</a></li>
                <li><a href="{{ route('designs.index') }}">Designs</a></li>
            </ul>
        </li>


        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Material Takeoff
                </span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('hero.index', ['type' => 'material']) }}">Hero Section</a></li>
                <li><a href="{{ route('pricing.index', ['type' => 'material']) }}">Pricing Section</a></li>
                <li><a href="{{route('requirement.index', ['type' => 'material']) }}">Required Section</a></li>
                <li><a href="{{ route('faq.index', ['type' => 'material']) }}">FAQ Section</a></li>
            </ul>
        </li>

        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Price Quote
                </span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('payments.index') }}">Payments</a></li>
            </ul>
        </li>


        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Design Orders
                </span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('admin.orders.index') }}">
                        Orders</a></li>
            </ul>
        </li>


        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Manage Aritical
                </span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('blogs.index') }}">Articals List</a></li>
            </ul>
        </li>


        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Manage Review
                </span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('reviews.index') }}">Reviews List</a></li>
            </ul>
        </li>


        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Website Settings
                </span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('settings.index') }}">Update Settings</a></li>
                <li><a href="{{ route('hours.index') }}">Service Hours</a></li>
            </ul>
        </li>


        <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Pages Text
                </span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ route('homepage') }}">Home Page</a></li>
                <li><a href="{{ route('faq.homepage') }}">FAQ Section Text</a></li>
                <li><a href="{{ route('pricepage') }}">Price Page Text</a></li>
                <li><a href="{{ route('pages.index') }}">Dynamic Pages</a></li>
            </ul>
        </li>




    </ul>
</div><!-- END: Sidebar-->