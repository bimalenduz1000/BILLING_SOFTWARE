<!-- SIDEBAR -->

<nav id="sidebar">

    <div class="sidebar_blog_1">

        <div class="sidebar-header">

            <div class="logo_section">

                <a href="index.html">

                    <img class="logo_icon img-responsive" src="images/logo/JeeVerse.png" alt="JeeVerse Billing Software" />

                </a>

            </div>

        </div>

        <div class="sidebar_user_info">

            <div class="icon_setting"></div>

            <div class="user_profle_side">

                <div class="user_img">

                    <img class="img-responsive" src="images/layout_img/user_img.png" alt="#" />

                </div>

                <div class="user_info">

                    <h6>
                        JeeVerse GST Billing
                    </h6>

                </div>

            </div>

        </div>

    </div>

    <!-- SIDEBAR MENU -->

    <div class="sidebar_blog_2">
        
        <a href="{{ url('/') }}">

            <button
                style="
        background:#4f6df5;
        border:none;
        margin-left: 70px;
        padding:10px 22px;
        border-radius:6px;
        font-size:15px;
        font-weight:500;
        color:white;
        cursor:pointer;
        box-shadow:0 2px 5px rgba(0,0,0,0.15);
    ">

                Dashboard

            </button>

        </a>
        ```


        <ul class="list-unstyled components">

            <!-- PARTIES -->

            <li class="active">

                <a href="#dashboard" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">

                    <i class="fa fa-dashboard yellow_color"></i>

                    <span>
                        Parties
                    </span>

                </a>

                <ul class="collapse list-unstyled" id="dashboard">

                    <li>

                        <a href="{{ url('/addParty')}}">

                            <span>
                                New Party
                            </span>

                        </a>

                    </li>

                    <li>

                        <a href="{{ url('/manageParty')}}">

                            <span>
                                Manage Party
                            </span>

                        </a>

                    </li>

                </ul>

            </li>

            <!-- GST BILLING -->

            <li>

                <a href="#element" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">

                    <i class="fa fa-diamond purple_color"></i>

                    <span>
                        GST Billing
                    </span>

                </a>

                <ul class="collapse list-unstyled" id="element">

                    <li>

                        <a href="{{url('/addBill')}}">

                            <span>
                                Create Bill
                            </span>

                        </a>

                    </li>

                    <li>

                        <a href="{{url('/manageBill')}}">

                            <span>
                                Manage All Bills
                            </span>

                        </a>

                    </li>

                    <li>

                        <a href="{{ route('vendor-invoice.create')}}">

                            <span>
                                Create Vendor Bill
                            </span>

                        </a>

                    </li>

                </ul>

            </li>

        </ul>

    </div>

</nav>

<!-- END SIDEBAR -->
