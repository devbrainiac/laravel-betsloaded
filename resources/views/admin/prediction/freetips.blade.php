@extends('admin.layouts.app')
@section('panel')
    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <!-- AnyTime Picker CSS -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/anytime/5.2.0/anytime.min.css" rel="stylesheet" />
        <style>
            .has-error .form-control {
                border-color: #dc3545;
            }
            .text-danger {
                color: #dc3545;
                font-size: 0.875em;
            }
        </style>
    @endpush

    <div class="content">
        <div class="row">
            <div class="col-lg-12">
                <form action="{{ route('admin.prediction.pfreetips') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card">
                        <div class="card-header"></div>
                        <div class="card-body">
                            <label class="required">TEAM ONE</label>
                            <div class="form-group">
                                <select id="teamOne-select" name="teamOne" class="form-control select2" required>
                                    @foreach ($teams as $team)
                                        <option value="{{ $team->id }}">{{ $team->name }} ({{ $team->country }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <label class="required">TEAM TWO</label>
                            <div class="form-group">
                                <select id="teamTwo-select" name="teamTwo" class="form-control select2" required>
                                    @foreach ($teams as $team)
                                        <option value="{{ $team->id }}">{{ $team->name }} ({{ $team->country }})</option>
                                    @endforeach
                                </select>
                            </div>

                           <label class="required">SELECT LEAGUE</label>
                            <div class="form-group">
                                <select id="league-select" name="league" class="form-control select2" required>
                                    @foreach ($leagues as $league)
                                        <option value="{{ $league->id }}">{{ $league->name }} ({{ $league->country }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <label class="required">Match Date</label>
                            <div class="form-group">
                                <input class="form-control datepicker" name="gameDate" type="text"
                                    placeholder="MATCH DATE *" id="matchdate" required readonly>
                            </div>

                            <label class="required">Match Time</label>
                            <div class="form-group">
                                <input class="form-control timepicker" id="matchtime" name="gameTime" type="text"
                                    placeholder="MATCH TIME *" required readonly>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <label class="required">TIP</label>
                                    <div class="form-group">
                                        <select name="tip" class="form-control select-tip" id="tip-select" required>
                                            <option value="">Select Tip</option>
                                            @foreach ($tips as $tip)
                                                <option value="{{ $tip->id }}">{{ $tip->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="">Odds</label>
                                    <div class="form-group">
                                        <input type="number" step="0.01" class="form-control ms-2" name="odds"
                                            placeholder="Enter Odds">
                                    </div>
                                </div>
                            </div>

                            <!-- Sub-tips container -->
                            <div id="sub-tips-container" style="display: none;">
                                <div class="row">
                                    <div class="form-group col-md-4" id="draw-no-bet" style="display: none;">
                                        <label class="required">DRAW NO BET</label>
                                        <select name="drawNoBet" class="form-control" required>
                                            <option value="1 DNB">1 DNB</option>
                                            <option value="2 DNB">2 DNB</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4" id="double-chance" style="display: none;">
                                        <label class="required">DOUBLE CHANCE</label>
                                        <select name="doubleChance" class="form-control" required>
                                            <option value="1X">1X</option>
                                            <option value="12">12</option>
                                            <option value="X2">X2</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4" id="straight-win" style="display: none;">
                                        <label class="required">STRAIGHT WIN</label>
                                        <select name="straightWin" class="form-control" required>
                                            <option value="Home (1)">Home (1)</option>
                                            <option value="Away (2)">Away (2)</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4" id="over-1-5" style="display: none;">
                                        <label class="required">OVER 1.5 GOALS</label>
                                        <select name="oneFiveGoals" class="form-control" required>
                                            <option value="Over 1.5">Over 1.5</option>
                                            <option value="Under 1.5">Under 1.5</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4" id="over-2-5" style="display: none;">
                                        <label class="required">OVER/UNDER 2.5 GOALS</label>
                                        <select name="twoFiveGoals" class="form-control" required>
                                            <option value="Over 2.5">Over 2.5</option>
                                            <option value="Under 2.5">Under 2.5</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4" id="o-u-3-5-goals" style="display: none;">
                                        <label class="required">O/U 3.5 GOALS</label>
                                        <select name="threeFiveGoals" class="form-control" required>
                                            <option value="Over 3.5">Over 3.5</option>
                                            <option value="Under 3.5">Under 3.5</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4" id="btts-gg" style="display: none;">
                                        <label class="required">BTTS/GG</label>
                                        <select name="BTTS" class="form-control" required>
                                            <option value="Yes (GG)">Yes (GG)</option>
                                            <option value="No (NG)">No (NG)</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4" id="draws" style="display: none;">
                                        <label class="required">DRAWS</label>
                                        <select name="draws" class="form-control" required>
                                            <option value="Draw (X)">Draw (X)</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4" id="corners" style="display: none;">
                                        <label>MATCH CORNERS</label>
                                        <input type="text" name="matchCorners" class="form-control" placeholder="leave blank if nothing">
                                    </div>
                                    <div class="form-group col-md-4" id="cards" style="display: none;">
                                        <label>MATCH CARDS</label>
                                        <input type="text" name="matchCards" class="form-control" placeholder="leave blank if nothing">
                                    </div>
                                    <div class="form-group col-md-4" id="halftime-results" style="display: none;">
                                        <label class="required">HALFTIME RESULTS</label>
                                        <select name="HTResults" class="form-control" required>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="X">X</option>
                                            <option value="12">12</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4" id="over-0-5-ht" style="display: none;">
                                        <label class="required">OVER 0.5 GOALS HT</label>
                                        <select name="overZeroFiveHT" class="form-control" required>
                                            <option value="Over 0.5">Over 0.5</option>
                                            <option value="Under 0.5">Under 0.5</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <label class="required">Prediction of the Day</label>
                                    <div class="form-group">
                                        <select name="pod" class="form-control" required>
                                            <option value="no">No</option>
                                            <option value="yes">Yes</option>
                                        </select>
                                        <span class="form-text">If YES, this game will show on homepage under Prediction of the Day</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Homepage Predictions</label>
                                        <select name="homepicks" class="form-control">
                                            <option value="Yes">Yes</option>
                                            <option value="No" selected>No</option>
                                        </select>
                                        <small class="text-danger">If YES, this game will show on homepage under Punter's Picks</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('script')
        <!-- Include jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <!-- Include Select2 -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- Include AnyTime Picker -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/anytime/5.2.0/anytime.min.js"></script>
        <!-- Include SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            $(document).ready(function () {
                // Initialize Select2 for tip select
                $('.select-tip').select2({
                    placeholder: "Select Tip",
                    allowClear: true
                });

                // Handle tip selection change
                $('#tip-select').on('change', function () {
                    var tipId = $(this).val();
                    // Hide all sub-tip fields and container
                    $('#sub-tips-container').hide();
                    $('#sub-tips-container .form-group').hide();

                    // Show relevant sub-tip field based on tip ID
                    if (tipId) {
                        $('#sub-tips-container').show();
                        switch (parseInt(tipId)) {
                            case 3: // Draw No Bet
                                $('#draw-no-bet').show();
                                break;
                            case 4: // Double Chance
                                $('#double-chance').show();
                                break;
                            case 5: // Straight Win
                                $('#straight-win').show();
                                break;
                            case 6: // Over 1.5
                                $('#over-1-5').show();
                                break;
                            case 7: // Over 2.5
                                $('#over-2-5').show();
                                break;
                            case 8: // O/U 3.5 Goals
                                $('#o-u-3-5-goals').show();
                                break;
                            case 9: // BTTS/GG
                                $('#btts-gg').show();
                                break;
                            case 10: // Draws
                                $('#draws').show();
                                break;
                            case 11: // Corners
                                $('#corners').show();
                                break;
                            case 12: // Cards
                                $('#cards').show();
                                break;
                            case 13: // Halftime Results
                                $('#halftime-results').show();
                                break;
                            case 14: // Over 0.5 HT
                                $('#over-0-5-ht').show();
                                break;
                            default:
                                $('#sub-tips-container').hide();
                                break;
                        }
                    }
                });

                // Initialize Select2 for team and league selects
                $('#teamOne-select, #teamTwo-select').select2({
                    placeholder: "Search for a team...",
                    allowClear: true,
                    ajax: {
                        url: "{{ route('admin.leagues.tsearch') }}",
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term || '',
                                page: params.page || 1
                            };
                        },
                        processResults: function (data, params) {
                            params.page = params.page || 1;
                            return {
                                results: data.items.map(function (item) {
                                    return {
                                        id: item.id,
                                        text: item.name + ' (' + item.country + ')',
                                        name: item.name,
                                        country: item.country
                                    };
                                }),
                                pagination: {
                                    more: (params.page * 10) < data.total_count
                                }
                            };
                        },
                        cache: true
                    },
                    minimumInputLength: 1,
                    templateResult: function (data) {
                        if (!data.id) {
                            return data.text;
                        }
                        return $('<span>' + data.name + ' <small>(' + data.country + ')</small></span>');
                    },
                    templateSelection: function (data) {
                        return data.text || data.name + ' (' + data.country + ')';
                    }
                });

              $('#league-select').select2({
    placeholder: "Search for a league...",
    allowClear: true,
    ajax: {
        url: "{{ route('admin.leagues.lsearch') }}",
        dataType: 'json',
        delay: 250,
        data: function (params) {
            return {
                q: params.term || '',
                page: params.page || 1
            };
        },
        processResults: function (data, params) {
            params.page = params.page || 1;
            return {
                results: data.items.map(function (item) {
                    return {
                        id: item.id,
                        text: item.name + ' (' + item.country + ')'
                    };
                }),
                pagination: {
                    more: (params.page * 10) < data.total_count
                }
            };
        },
        cache: true
    },
    minimumInputLength: 2,
    templateResult: function (data) {
        if (!data.id) {
            return data.text;
        }
        return $('<span>' + data.text + '</span>');
    },
    templateSelection: function (data) {
        return data.text;
    }
});

                // Initialize date and time pickers
                AnyTime.picker("matchdate", {
                    format: "%d-%m-%Y",
                    firstDOW: 1,
                    labelTitle: "Select Date",
                    labelDayOfMonth: "Day",
                    labelMonth: "Month",
                    labelYear: "Year"
                });

                AnyTime.picker("matchtime", {
                    format: "%I:%i %p",
                    formatUtcOffset: "%:00",
                    labelTitle: "Select Time",
                    labelHour: "Hour",
                    labelMinute: "Minute",
                    labelAmPm: "AM/PM"
                });

                // Handle form submission via AJAX
                $('form').on('submit', function (e) {
                    e.preventDefault(); // Prevent default form submission

                    var form = $(this);
                    var formData = new FormData(form[0]); // Create FormData object for file uploads
                    var submitButton = form.find('button[type="submit"]');

                    // Disable submit button to prevent multiple submissions
                    submitButton.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...');

                    // Clear previous error messages and styles
                    $('.text-danger').remove();
                    $('.form-group').removeClass('has-error');

                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: response.message,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    form[0].reset();
                                    $('.select2').val('').trigger('change'); 
                                    $('#sub-tips-container').hide(); 
                                    $('html, body').animate({ scrollTop: 0 }, 'fast');
                                });
                            }
                        },
                        error: function (xhr) {
                            var errors = xhr.responseJSON.errors;
                            var errorMessage = '<ul style="text-align: left;">';
                            $.each(errors, function (key, value) {
                                errorMessage += '<li>' + value[0] + '</li>';
                                var field = $('[name="' + key + '"]');
                                field.closest('.form-group').addClass('has-error')
                                    .append('<span class="text-danger">' + value[0] + '</span>');
                            });
                            errorMessage += '</ul>';

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                html: errorMessage,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                $('html, body').animate({
                                    scrollTop: $('.has-error').first().offset().top - 100
                                }, 'fast');
                            });
                        },
                        complete: function () {
                            submitButton.prop('disabled', false).text('Submit');
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection