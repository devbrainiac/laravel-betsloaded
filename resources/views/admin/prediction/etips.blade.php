@extends('admin.layouts.app')
@section('panel')

@push('style')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
@endpush

<div class="content">
    <div class="row">
        <div class="col-lg-12">
            <form id="predictionForm" action="{{ route('admin.prediction.ftipsupdate', $prediction->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" value="{{ $prediction->id }}">

                <div class="card">
                    <div class="card-body">
                        <!-- TEAM ONE -->
                        <label class="required">TEAM ONE</label>
                        <div class="form-group">
                            <select id="teamOne-select" name="teamOne" class="form-control select2" required>
                                @foreach ($teams as $team)
                                    <option value="{{ $team->id }}" {{ $prediction->team_one_id == $team->id ? 'selected' : '' }}>
                                        {{ $team->name }} ({{ $team->country }})
                                    </option>
                                @endforeach
                            </select>
                            @error('teamOne') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- TEAM TWO -->
                        <label class="required">TEAM TWO</label>
                        <div class="form-group">
                            <select id="teamTwo-select" name="teamTwo" class="form-control select2" required>
                                @foreach ($teams as $team)
                                    <option value="{{ $team->id }}" {{ $prediction->team_two_id == $team->id ? 'selected' : '' }}>
                                        {{ $team->name }} ({{ $team->country }})
                                    </option>
                                @endforeach
                            </select>
                            @error('teamTwo') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- SELECT LEAGUE -->
                        <label class="required">SELECT LEAGUE</label>
                        <div class="form-group">
                            <select id="league-select" name="league" class="form-control select2" required>
                                @foreach ($leagues as $league)
                                    <option value="{{ $league->id }}" {{ $prediction->league_id == $league->id ? 'selected' : '' }}>
                                        {{ $league->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('league') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Match Date -->
                        <label class="required">Match Date</label>
                       
                        <div class="form-group">
                            <input class="form-control datepicker" name="gameDate" type="text"
                                   placeholder="MATCH DATE *" id="matchdate" required readonly
                                   value="{{ Illuminate\Support\Carbon::parse($prediction->game_date)->format('d-m-Y') }}">
                            @error('gameDate') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Match Time -->
                        <label class="required">Match Time</label>
                        <div class="form-group">
                            <input class="form-control timepicker" id="matchtime" name="gameTime" type="text"
                                   placeholder="MATCH TIME *" required readonly
                                   value="{{ Illuminate\Support\Carbon::parse($prediction->game_time)->format('h:i A') }}">
                            @error('gameTime') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <!-- TIP -->
                                <label class="required">TIP</label>
                                <div class="form-group">
                                    <select name="tip" class="form-control select-tip" id="tip-select" required>
                                        <option value="">Select Tip</option>
                                        @foreach ($tips as $tip)
                                            <option value="{{ $tip->id }}" {{ $prediction->tip_id == $tip->id ? 'selected' : '' }}>
                                                {{ $tip->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('tip') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-6">
                                <!-- Odds -->
                                <label class="required">Odds</label>
                                <div class="form-group">
                                    <input type="number" step="0.01" class="form-control ms-2" name="odds"
                                           placeholder="Enter Odds" required value="{{ $prediction->odds }}">
                                    @error('odds') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Sub-tips container -->
                        <div id="sub-tips-container" style="display: {{ $prediction->tip_id >= 3 && $prediction->tip_id <= 14 ? 'block' : 'none' }};">
                            <div class="row">
                                <div class="form-group col-md-4" id="draw-no-bet" style="display: {{ $prediction->tip_id == 3 ? 'block' : 'none' }};">
                                    <label class="required">DRAW NO BET</label>
                                    <select name="drawNoBet" class="form-control">
                                        <option value="1 DNB" {{ $prediction->subtips == '1 DNB' ? 'selected' : '' }}>1 DNB</option>
                                        <option value="2 DNB" {{ $prediction->subtips == '2 DNB' ? 'selected' : '' }}>2 DNB</option>
                                    </select>
                                    @error('drawNoBet') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-4" id="double-chance" style="display: {{ $prediction->tip_id == 4 ? 'block' : 'none' }};">
                                    <label class="required">DOUBLE CHANCE</label>
                                    <select name="doubleChance" class="form-control">
                                        <option value="1X" {{ $prediction->subtips == '1X' ? 'selected' : '' }}>1X</option>
                                        <option value="12" {{ $prediction->subtips == '12' ? 'selected' : '' }}>12</option>
                                        <option value="X2" {{ $prediction->subtips == 'X2' ? 'selected' : '' }}>X2</option>
                                    </select>
                                    @error('doubleChance') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-4" id="straight-win" style="display: {{ $prediction->tip_id == 5 ? 'block' : 'none' }};">
                                    <label class="required">STRAIGHT WIN</label>
                                    <select name="straightWin" class="form-control">
                                        <option value="Home (1)" {{ $prediction->subtips == 'Home (1)' ? 'selected' : '' }}>Home (1)</option>
                                        <option value="Away (2)" {{ $prediction->subtips == 'Away (2)' ? 'selected' : '' }}>Away (2)</option>
                                    </select>
                                    @error('straightWin') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-4" id="over-1-5" style="display: {{ $prediction->tip_id == 6 ? 'block' : 'none' }};">
                                    <label class="required">OVER 1.5 GOALS</label>
                                    <select name="oneFiveGoals" class="form-control">
                                        <option value="Over 1.5" {{ $prediction->subtips == 'Over 1.5' ? 'selected' : '' }}>Over 1.5</option>
                                        <option value="Under 1.5" {{ $prediction->subtips == 'Under 1.5' ? 'selected' : '' }}>Under 1.5</option>
                                    </select>
                                    @error('oneFiveGoals') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-4" id="over-2-5" style="display: {{ $prediction->tip_id == 7 ? 'block' : 'none' }};">
                                    <label class="required">OVER/UNDER 2.5 GOALS</label>
                                    <select name="twoFiveGoals" class="form-control">
                                        <option value="Over 2.5" {{ $prediction->subtips == 'Over 2.5' ? 'selected' : '' }}>Over 2.5</option>
                                        <option value="Under 2.5" {{ $prediction->subtips == 'Under 2.5' ? 'selected' : '' }}>Under 2.5</option>
                                    </select>
                                    @error('twoFiveGoals') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-4" id="o-u-3-5-goals" style="display: {{ $prediction->tip_id == 8 ? 'block' : 'none' }};">
                                    <label class="required">O/U 3.5 GOALS</label>
                                    <select name="threeFiveGoals" class="form-control">
                                        <option value="Over 3.5" {{ $prediction->subtips == 'Over 3.5' ? 'selected' : '' }}>Over 3.5</option>
                                        <option value="Under 3.5" {{ $prediction->subtips == 'Under 3.5' ? 'selected' : '' }}>Under 3.5</option>
                                    </select>
                                    @error('threeFiveGoals') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-4" id="btts-gg" style="display: {{ $prediction->tip_id == 9 ? 'block' : 'none' }};">
                                    <label class="required">BTTS/GG</label>
                                    <select name="BTTS" class="form-control">
                                        <option value="Yes (GG)" {{ $prediction->subtips == 'Yes (GG)' ? 'selected' : '' }}>Yes (GG)</option>
                                        <option value="No (NG)" {{ $prediction->subtips == 'No (NG)' ? 'selected' : '' }}>No (NG)</option>
                                    </select>
                                    @error('BTTS') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-4" id="draws" style="display: {{ $prediction->tip_id == 10 ? 'block' : 'none' }};">
                                    <label class="required">DRAWS</label>
                                    <select name="draws" class="form-control">
                                        <option value="Draw (X)" {{ $prediction->subtips == 'Draw (X)' ? 'selected' : '' }}>Draw (X)</option>
                                    </select>
                                    @error('draws') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-4" id="corners" style="display: {{ $prediction->tip_id == 11 ? 'block' : 'none' }};">
                                    <label>MATCH CORNERS</label>
                                    <input type="text" name="matchCorners" class="form-control" placeholder="leave blank if nothing"
                                           value="{{ $prediction->subtips }}">
                                    @error('matchCorners') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-4" id="cards" style="display: {{ $prediction->tip_id == 12 ? 'block' : 'none' }};">
                                    <label>MATCH CARDS</label>
                                    <input type="text" name="matchCards" class="form-control" placeholder="leave blank if nothing"
                                           value="{{ $prediction->subtips }}">
                                    @error('matchCards') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-4" id="halftime-results" style="display: {{ $prediction->tip_id == 13 ? 'block' : 'none' }};">
                                    <label class="required">HALFTIME RESULTS</label>
                                    <select name="HTResults" class="form-control">
                                        <option value="1" {{ $prediction->subtips == '1' ? 'selected' : '' }}>1</option>
                                        <option value="2" {{ $prediction->subtips == '2' ? 'selected' : '' }}>2</option>
                                        <option value="X" {{ $prediction->subtips == 'X' ? 'selected' : '' }}>X</option>
                                        <option value="12" {{ $prediction->subtips == '12' ? 'selected' : '' }}>12</option>
                                    </select>
                                    @error('HTResults') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-md-4" id="over-0-5-ht" style="display: {{ $prediction->tip_id == 14 ? 'block' : 'none' }};">
                                    <label class="required">OVER 0.5 GOALS HT</label>
                                    <select name="overZeroFiveHT" class="form-control">
                                        <option value="Over 0.5" {{ $prediction->subtips == 'Over 0.5' ? 'selected' : '' }}>Over 0.5</option>
                                        <option value="Under 0.5" {{ $prediction->subtips == 'Under 0.5' ? 'selected' : '' }}>Under 0.5</option>
                                    </select>
                                    @error('overZeroFiveHT') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <!-- Prediction of the Day -->
                                <label class="required">Prediction of the Day</label>
                                <div class="form-group">
                                    <select name="pod" class="form-control" required>
                                        <option value="">Select Option</option>
                                        <option value="yes" {{ $prediction->pod == 'yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="no" {{ $prediction->pod == 'no' ? 'selected' : '' }}>No</option>
                                    </select>
                                    <span class="form-text">If YES, this game will show on homepage under Prediction of the Day</span>
                                    @error('pod') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-6">
                                <!-- Homepage Predictions -->
                                <label class="required">Homepage Predictions</label>
                                <div class="form-group">
                                    <select name="homepicks" class="form-control" required>
                                        <option value="Yes" {{ $prediction->homepicks == 'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ $prediction->homepicks == 'No' ? 'selected' : '' }}>No</option>
                                    </select>
                                    <small class="text-danger">If YES, this game will show on homepage under Punter's Picks</small>
                                    @error('homepicks') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn--primary w-100 h-45">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        $(document).ready(function () {
            // Initialize Select2 for selects
            $('.select2').select2({
                placeholder: "Search...",
                allowClear: true
            });

            $('.select-tip').select2({
                placeholder: "Select Tip",
                allowClear: true
            });

            // Team and League Select2 with AJAX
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
                    if (!data.id) return data.text;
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

            // Handle tip selection change
            $('#tip-select').on('change', function () {
                var tipId = parseInt($(this).val());
                $('#sub-tips-container').hide();
                $('#sub-tips-container .form-group').hide();

                if (tipId >= 3 && tipId <= 14) {
                    $('#sub-tips-container').show();
                    switch (tipId) {
                        case 3: $('#draw-no-bet').show(); break;
                        case 4: $('#double-chance').show(); break;
                        case 5: $('#straight-win').show(); break;
                        case 6: $('#over-1-5').show(); break;
                        case 7: $('#over-2-5').show(); break;
                        case 8: $('#o-u-3-5-goals').show(); break;
                        case 9: $('#btts-gg').show(); break;
                        case 10: $('#draws').show(); break;
                        case 11: $('#corners').show(); break;
                        case 12: $('#cards').show(); break;
                        case 13: $('#halftime-results').show(); break;
                        case 14: $('#over-0-5-ht').show(); break;
                    }
                }
            });

            // Trigger change event on page load to show correct sub-tip
            $('#tip-select').trigger('change');

            // Date and Time Pickers
            AnyTime.picker("matchdate", { format: "%d-%m-%Y", firstDOW: 1 });
            $("#matchtime").AnyTime_picker({ format: "%h:%i %p", firstDOW: 1 });

            // AJAX Form Submission
            $('#predictionForm').on('submit', function (e) {
                e.preventDefault(); // Prevent default form submission

                // Clear previous error messages
                $('.text-danger').remove();

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: new FormData(this),
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.notify && response.notify[0][0] === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.notify[0][1],
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Optionally redirect or refresh data
                                    window.location.href = "{{ route('admin.prediction.mfreetips') }}"; // Redirect to predictions list
                                }
                            });
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) { // Validation error
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, messages) {
                                let input = $('[name="' + key + '"]');
                                input.after('<span class="text-danger">' + messages[0] + '</span>');
                            });
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: 'Please check the form for errors.',
                                confirmButtonText: 'OK'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An error occurred while updating the prediction.',
                                confirmButtonText: 'OK'
                            });
                        }
                    }
                });
            });
        });
    </script>
@endpush