@extends('admin.layouts.app')
@push('style')

@endpush

@section('panel')
    <div class="content">
        <div class="row">
            <div class="col-lg-12">
                @php
                    $request = request();
                    $tableName = 'users_list';

                    $tableConfiguration = tableConfiguration($tableName);
                    $countries = json_decode(file_get_contents(resource_path('views/partials/country.json')));

                    $countries = collect($countries)->map(function ($country) {
                        return $country->country;
                    });

                    $countryOptions = array_values($countries->toArray());

                    $columns = collect([
                        prepareTableColumn('id', 'ID.'),
                        prepareTableColumn('fullname', 'Name'),
                        prepareTableColumn('email', 'Email'),
                        prepareTableColumn('username', 'Username'),
                        prepareTableColumn('country', 'Country', filter: 'select', filterOptions: $countryOptions),
                        prepareTableColumn('created_at', 'Registered At', 'showDateTime("$item->created_at", "d M, Y")', filter: 'date')
                    ]);

                    $usersWithStatus = $users->map(function ($item) {
                        $item->isActive = ustatus($item->id);
                        $item->isEnable = dstatus($item->id);
                        return $item;
                    });

                    $action = [
                        'name' => 'Action',
                        'style' => 'dropdown',
                        'show' => 'true',
                        'buttons' => [
                            [
                                'name' => 'View Details',
                                'show' => 'true',
                                'class' => 'viewUserModalBtn',
                                'icon' => 'la la-eye', // Unchanged: Eye is appropriate for viewing
                                'attributes' => [
                                    'data-resource' => 'json_encode($item)',
                                    'data-modal_title' => 'trans("User Information")',
                                    'data-subscription' => 'json_encode($item->latestSubscription())',
                                ]
                            ],
                            [
                                'name' => 'Edit Details',
                                'show' => 'true',
                                'class' => 'editUserModalBtn',
                                'icon' => 'la la-edit', // Unchanged: Edit/pencil is appropriate
                                'attributes' => [
                                    'data-resource' => 'json_encode($item)',
                                    'data-modal_title' => 'trans("Edit User Details")',
                                    'data-update-url' => 'route("admin.users.update", $item->id)',
                                    'data-password-url' => 'route("admin.users.update.password", $item->id)',
                                ]
                            ],
                            [
                                'name' => 'Upgrade Account',
                                'show' => 'true',
                                'class' => 'upgradeUserModalBtn',
                                'icon' => 'la la-level-up', // Changed: Indicates progression/upgrade
                                'attributes' => [
                                    'data-resource' => 'json_encode($item)',
                                    'data-subscription' => 'json_encode($item->latestSubscription())',
                                    'data-modal_title' => 'trans("Upgrade User Account")',
                                    'data-upgrade-url' => 'route("admin.users.upgrade", $item->id)',
                                ]
                            ],
                            [
                                'name' => 'Login As User',
                                'link' => 'route("admin.users.login", $item->id)',
                                'show' => 'true',
                                'icon' => 'la la-sign-in', // Added: Represents logging in
                                'attributes' => [
                                    'target' => "json_encode('blank')"
                                ]
                            ],
                            [
                                'name' => 'Send Notification',
                                'link' => 'route("admin.users.notification.single", $item->id)',
                                'show' => 'true',
                                'icon' => 'la la-bell', // Added: Represents notifications/alerts
                            ],
                            [
                                'name' => 'Flag User',
                                'show' => function ($item) {
                                    return $item->isActive;
                                },
                                'class' => 'flagUserModalBtn',
                                'icon' => 'la la-flag', // Changed: Specific to flagging
                                'attributes' => [
                                    'data-resource' => 'json_encode($item)',
                                    'data-modal_title' => 'trans("Flag User")',
                                    'data-action' => 'route("admin.users.status", $item->id)',
                                ]
                            ],
                            [
                                'name' => 'Unflag User',
                                'show' => function ($item) {
                                    return !$item->isActive;
                                },
                                'class' => 'confirmationBtn',
                                'icon' => 'la la-flag-o', // Changed: Indicates removing a flag
                                'attributes' => [
                                    'data-action' => 'route("admin.users.status", $item->id)',
                                    'data-question' => 'trans("Are you sure to unflag this user?")'
                                ]
                            ],
                            [
                                'name' => 'Disable User',
                                'show' => function ($item) {
                                    return $item->isEnable;
                                },
                                'class' => 'confirmationBtn',
                                'icon' => 'la la-ban', // Changed: Represents disabling/blocking
                                'attributes' => [
                                    'data-action' => 'route("admin.prediction.vtipstatus", $item->id)',
                                    'data-question' => 'trans("Are you sure to unpublish this VIP prediction?")'
                                ]
                            ],
                            [
                                'name' => 'Enable User',
                                'show' => function ($item) {
                                    return !$item->isEnable;
                                },
                                'class' => 'confirmationBtn',
                                'icon' => 'la la-check', // Changed: Represents enabling/activation
                                'attributes' => [
                                    'data-action' => 'route("admin.prediction.vtipstatus", $item->id)',
                                    'data-question' => 'trans("Are you sure to publish this VIP prediction?")'
                                ]
                            ],
                            [
                                'name' => 'Delete User',
                                'show' => 'true',
                                'class' => 'confirmationBtn',
                                'icon' => 'la la-trash', // Changed: Standard for deletion
                                'attributes' => [
                                    'data-action' => 'route("admin.users.delete", $item->id)',
                                    'data-question' => 'trans("Are you sure to delete this user ?")'
                                ]
                            ],
                        ],
                    ];

                    if ($tableConfiguration) {
                        $visibleColumns = $tableConfiguration->visible_columns;
                    } else {
                        $visibleColumns = $columns->pluck('id')->toArray();
                    }
                @endphp

                <x-viser_table.table :data="$users" :columns="$columns" :action="$action" :columnConfig="true"
                    :tableName="$tableName" :visibleColumns="$visibleColumns"
                    class="table-responsive--md table-responsive" />

                <x-confirmation-modal />

                <!-- Flag User Modal -->
                <div class="modal fade" id="cuModal" tabindex="-1" role="dialog" aria-labelledby="cuModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="cuModalLabel">Flag User</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <form action="" method="POST">
                                @csrf
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="reason" class="required">Reason for Ban</label>
                                        <textarea name="reason" id="reason" class="form-control" required></textarea>
                                    </div>
                                    <div class="status"></div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- View Details Modal -->
                <div class="modal fade" id="userInfoModal" tabindex="-1" role="dialog" aria-labelledby="userInfoModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title font-weight-bold" id="userInfoModalLabel">
                                    <i class="now-ui-icons users_single-02"></i> User Information
                                </h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div id="userinfobody">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="card-body">
                                                    <div class="text-center mb-3">
                                                        <img src="../assets/img/user.png"
                                                            class="img-rounded profilePicPreview img-fluid rounded-circle"
                                                            style="max-height: 120px; border: 3px solid #1D8CF8;">
                                                    </div>
                                                    <table class="table table-striped table-hover">
                                                        <tbody>
                                                            <tr>
                                                                <th class="text-muted">Subscription Status</th>
                                                                <td id="subscription-status"></td>
                                                            </tr>
                                                            <tr>
                                                                <th class="text-muted">Last Subscription</th>
                                                                <td id="last-subscription"></td>
                                                            </tr>
                                                            <tr>
                                                                <th class="text-muted">Next Due Date</th>
                                                                <td id="next-due-date"></td>
                                                            </tr>
                                                            <tr>
                                                                <th class="text-muted">Subscription Count</th>
                                                                <td id="subscription-count"></td>
                                                            </tr>
                                                            <tr>
                                                                <th class="text-muted">Full Name</th>
                                                                <td id="full-name"></td>
                                                            </tr>
                                                            <tr>
                                                                <th class="text-muted">Username</th>
                                                                <td id="username"></td>
                                                            </tr>
                                                            <tr>
                                                                <th class="text-muted">Email Address</th>
                                                                <td id="email"></td>
                                                            </tr>
                                                            <tr>
                                                                <th class="text-muted">Phone Number</th>
                                                                <td id="phone"></td>
                                                            </tr>
                                                            <tr>
                                                                <th class="text-muted">Country</th>
                                                                <td id="country"></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>

                <!-- Edit Details Modal -->
                <div class="modal fade" id="editUserModal" tabindex="-1" role="dialog" aria-labelledby="editUserModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editUserModalLabel">
                                    Edit User Details
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card-body">
                                                <form id="userinfoform" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="userid" id="edit-userid">
                                                    <div class="form-group">
                                                        <label for="edit-name" class="required">First Name</label>
                                                        <input id="edit-name" class="form-control" name="firstname" type="text"
                                                            required>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="edit-name" class="required">Last Name</label>
                                                        <input id="edit-name" class="form-control" name="lastname" type="text"
                                                            required>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="edit-username" class="required">Username</label>
                                                        <input id="edit-username" class="form-control" name="username"
                                                            type="text" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="edit-email" class="required">Email Address</label>
                                                        <input id="edit-email" class="form-control" name="email"
                                                            type="email" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <div id="infosettingstatus"></div>
                                                        <button class="btn btn-primary btn-round" type="submit">Save
                                                            Changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card-body">
                                                <h4 class="font-weight-bold" style="margin-top: 0px !important;">Change User Password</h4>
                                                <hr>
                                                <form id="userpassword" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="userid" id="password-userid">
                                                    <div class="form-group">
                                                        <label for="newpass" class="required">New Password</label>
                                                        <input id="newpass" class="form-control" name="newpass"
                                                            type="password" required placeholder="New Password">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="confirmpass" class="required">Confirm Password</label>
                                                        <input id="confirmpass" class="form-control" name="confirmpass"
                                                            type="password" required placeholder="Confirm New Password">
                                                    </div>
                                                    <div class="form-group">
                                                        <div id="passwordsettingstatus"></div>
                                                        <button class="btn btn-primary btn-round" type="submit">Update
                                                            Password</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>

                <!-- Upgrade Account Modal -->
                <div class="modal fade" id="upgradeUserModal" tabindex="-1" role="dialog"
                    aria-labelledby="upgradeUserModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title font-weight-bold" id="upgradeUserModalLabel">
                                    <i class="now-ui-icons business_money-coins"></i> Upgrade User Account
                                </h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <div class="text-center mb-3">
                                                <img src="../assets/img/user.png"
                                                    class="img-rounded profilePicPreview img-fluid rounded-circle"
                                                    style="max-height: 120px; border: 3px solid #1D8CF8;">
                                            </div>
                                        </div>
                                        <div class="col-sm-8">
                                            <h4 id="upgrade-fullname" class="font-weight-bold"></h4>
                                            <small id="upgrade-email"></small><br>
                                            <small id="upgrade-status" class="text-danger"></small>
                                        </div>
                                        <div class="col-md-12">
                                            <hr>
                                            <form id="upgradeform" method="POST">
                                                @csrf
                                                <input type="hidden" name="userid" id="upgrade-userid">
                                                <div class="form-group">
                                                    <label for="type" class="required">Subscription Type</label>
                                                    <select class="form-control" name="type" id="type" required>
                                                        <option value="">- Select Subscription Type -</option>
                                                        @foreach ($plans as $plan)
                                                            <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="datesub" class="required">Date Subscribed
                                                        (YYYY-MM-DD)</label>
                                                    <input class="form-control" name="datesub" id="datesub" type="date"
                                                        required>
                                                </div>
                                                <div class="form-group">
                                                    <div id="upgradestatus"></div>
                                                    <button class="btn btn-primary btn-round" type="submit">Save
                                                        Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ asset('assets/admin/js/cu-modal.js') }}"></script>
    <script>
        (function ($) {
            "use strict";

            // Handle Flag User modal
            $('.flagUserModalBtn').on('click', function () {
                let data = $(this).data();
                let modal = new bootstrap.Modal(document.getElementById('cuModal'));

                // Set form action for Flag User
                $('#cuModal form').attr('action', data.action || '');
                $('#cuModal .modal-title').text(data.modal_title || 'Flag User');

                modal.show();
            });

            // Handle View Details modal
            $('.viewUserModalBtn').on('click', function () {
                let data = $(this).data();
                let user = data.resource || {};
                let subscription = data.subscription || null;

                // Populate user information
                $('#full-name').text(user.fullname || 'N/A');
                $('#username').text(user.username || 'N/A');
                $('#email').text(user.email || 'N/A');
                $('#phone').text(user.phone || 'N/A');
                $('#country').text(user.country || 'N/A');

                // Populate subscription information
                if (subscription) {
                    let startDate = new Date(subscription.start_date).toLocaleString('en-US', {
                        weekday: 'long', day: 'numeric', month: 'short', year: 'numeric', hour: 'numeric', minute: 'numeric', hour12: true
                    });
                    let endDate = new Date(subscription.end_date).toLocaleString('en-US', {
                        weekday: 'long', day: 'numeric', month: 'short', year: 'numeric', hour: 'numeric', minute: 'numeric', hour12: true
                    });

                    $('#subscription-status').html(subscription.status == 'active'
                            ? '<span class="text-success">Active</span>'
                        : '<span class="text-danger">Expired</span>');
                    $('#last-subscription').text(startDate);
                    $('#next-due-date').text(endDate);
                    $('#subscription-count').text(user.subscriptions_count || '0');
                } else {
                    $('#subscription-status').html('<span class="text-danger">No Subscription</span>');
                    $('#last-subscription').text('N/A');
                    $('#next-due-date').text('N/A');
                    $('#subscription-count').text(user.subscriptions_count || '0');
                }

                // Update profile picture
                $('.profilePicPreview').attr('src', user.image_with_path || '../assets/img/user.png');

                // Show the modal
                let modal = new bootstrap.Modal(document.getElementById('userInfoModal'));
                modal.show();
            });

            // Handle Edit Details modal
            $('.editUserModalBtn').on('click', function () {
                let data = $(this).data();
                let user = data.resource || {};

                // Populate user details form
                $('#edit-userid').val(user.id || '');
                $('#edit-firstname').val(user.firstname || '');
                $('#edit-lastname').val(user.lastname || '');
                $('#edit-username').val(user.username || '');
                $('#edit-email').val(user.email || '');
                $('#userinfoform').attr('action', data.updateUrl || '');
                $('#userpassword').attr('action', data.passwordUrl || '');
                $('#password-userid').val(user.id || '');

                // Clear status messages
                $('#infosettingstatus').empty();
                $('#passwordsettingstatus').empty();

                // Show the modal
                let modal = new bootstrap.Modal(document.getElementById('editUserModal'));
                modal.show();
            });

            // Handle Upgrade Account modal
            $('.upgradeUserModalBtn').on('click', function () {
                let data = $(this).data();
                let user = data.resource || {};
                let subscription = data.subscription || null;

                // Populate user information
                $('#upgrade-userid').val(user.id || '');
                $('#upgrade-fullname').text(user.fullname || 'N/A');
                $('#upgrade-email').text(user.email || 'N/A');
                $('#upgrade-status').html(subscription && subscription.status == 'active'
                        ? '<span class="text-success">Subscribed</span>'
                    : '<span class="text-danger">Not Currently Subscribed</span>');
                $('.profilePicPreview').attr('src', user.image_with_path || '../assets/img/user.png');
                $('#upgradeform').attr('action', data.upgradeUrl || '');

                // Set default date to today
                let today = new Date().toISOString().split('T')[0];
                $('#datesub').val(today);

                // Clear status message
                $('#upgradestatus').empty();

                // Show the modal
                let modal = new bootstrap.Modal(document.getElementById('upgradeUserModal'));
                modal.show();
            });

            // Handle form submissions with AJAX for feedback
            $('#userinfoform').on('submit', function (e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function (response) {
                        $('#infosettingstatus').html('<div class="alert alert-success">User details updated successfully</div>');
                        setTimeout(() => $('#infosettingstatus').empty(), 3000);
                    },
                    error: function (xhr) {
                        let errors = xhr.responseJSON.errors || {};
                        let errorMsg = 'Failed to update details. ';
                        for (let key in errors) {
                            errorMsg += errors[key][0] + ' ';
                        }
                        $('#infosettingstatus').html('<div class="alert alert-danger">' + errorMsg + '</div>');
                    }
                });
            });

            $('#userpassword').on('submit', function (e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function (response) {
                        $('#passwordsettingstatus').html('<div class="alert alert-success">Password updated successfully</div>');
                        setTimeout(() => $('#passwordsettingstatus').empty(), 3000);
                    },
                    error: function (xhr) {
                        let errors = xhr.responseJSON.errors || {};
                        let errorMsg = 'Failed to update password. ';
                        for (let key in errors) {
                            errorMsg += errors[key][0] + ' ';
                        }
                        $('#passwordsettingstatus').html('<div class="alert alert-danger">' + errorMsg + '</div>');
                    }
                });
            });

            $('#upgradeform').on('submit', function (e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function (response) {
                        $('#upgradestatus').html('<div class="alert alert-success">Subscription upgraded successfully</div>');
                        setTimeout(() => $('#upgradestatus').empty(), 3000);
                    },
                    error: function (xhr) {
                        let errors = xhr.responseJSON.errors || {};
                        let errorMsg = 'Failed to upgrade subscription. ';
                        for (let key in errors) {
                            errorMsg += errors[key][0] + ' ';
                        }
                        $('#upgradestatus').html('<div class="alert alert-danger">' + errorMsg + '</div>');
                    }
                });
            });

            // Handle form submission for Flag User
            $(document).on('submit', '#cuModal form', function (e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function (response) {
                        $('#cuModal .status').html('<div class="alert alert-success">User banned successfully</div>');
                        setTimeout(() => {
                            $('#cuModal .status').empty();
                            $('#cuModal').modal('hide');
                        }, 2000);
                    },
                    error: function (xhr) {
                        let errors = xhr.responseJSON.errors || {};
                        let errorMsg = 'Failed to ban user. ';
                        for (let key in errors) {
                            errorMsg += errors[key][0] + ' ';
                        }
                        $('#cuModal .status').html('<div class="alert alert-danger">' + errorMsg + '</div>');
                    }
                });
            });


        })(jQuery);
    </script>
@endpush