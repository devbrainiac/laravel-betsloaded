@extends('admin.layouts.app')
@section('panel')
    @push('style')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slim-select/2.9.0/slimselect.min.css">
        <style>
            .ss-main {
                line-height: normal;
                height: auto;
                font-size: .8571em;
                border: 1px solid #e3e3e3;
                border-radius: 30px;
                padding: 10px 18px;
            }
        </style>
    @endpush

    <div class="content">
        <div class="row">
            <div class="col-lg-12">
                <form action="{{ route('admin.prediction.pviptips') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card">
                        <div class="card-header"></div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-lg-5">
                                    <label for="">MATCH DATE</label>
                                    <input class="form-control" name="gameDate" id="matchdate" type="text"
                                        placeholder="MATCH DATE *" required readonly>
                                </div>

                                <div class="form-group col-lg-5">
                                    <label for="">PREDICTION STORE</label>
                                    <select name="gameType" required class="form-control" id="">
                                        <option value="">**SELECT VIP STORE**</option>
                                        @foreach ($planNames as $planName)
                                            <option value="{{ $planName }}">{{ $planName }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-lg-2">
                                    <label for="">STATUS</label>
                                    <select name="status" required class="form-control" id="">
                                        <option value="0" selected>Publish Now</option>
                                        <option value="1">Save as Draft</option>
                                    </select>
                                </div>
                            </div>

                            <table id="predictionTable">
                                <tr>
                                    <td colspan="5" class="header">
                                        <input type="text" name="title" value="TICKET DATA" class="input-field" readonly>
                                    </td>
                                </tr>
                                <tr class="subheader">
                                    <td>COUNTRY</td>
                                    <td>MATCH</td>
                                    <td>PREDICTION</td>
                                    <td>ODD</td>
                                    <td>ACTION</td>
                                </tr>
                                <!-- Initial row -->
                                <tr class="match-row" data-index="0">
                                    <td><input type="text" name="matches[0][country]" class="input-field" required></td>
                                    <td><input type="text" name="matches[0][match]" class="input-field" required></td>
                                    <td><input type="text" name="matches[0][prediction]" class="input-field" required></td>
                                    <td><input type="text" name="matches[0][odd]" class="input-field" ></td>
                                    <td><button type="button" class="remove-btn" onclick="removeMatchRow(this)">Remove</button></td>
                                </tr>
                            </table>

                            <button type="button" class="add-btn" onclick="addMatchRow()">+ Add Match</button>

                            <table class="footer-table">
                                <tr>
                                    <td width="30%"></td>
                                    <td width="30%">Total Odds</td>
                                    <td width="40%"><input type="text" name="total_odds" class="input-field" ></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Booking Code</td>
                                    <td><input type="text" name="booking_code" class="input-field"></td>
                                </tr>
                            </table>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        .header {
            background-color: #2c3e50;
            color: white;
            font-size: 24px;
            font-family: 'Trebuchet MS', sans-serif;
            font-weight: bold;
            padding: 15px;
        }

        .subheader td {
            background-color: #ecf0f1;
            font-weight: bold;
            color: #2c3e50;
        }

        .input-field {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }

        .input-field:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52,152,219,0.3);
        }

        .add-btn {
            background-color: #27ae60;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 10px 0;
            transition: background-color 0.3s;
        }

        .add-btn:hover {
            background-color: #219653;
        }

        .remove-btn {
            background-color: #e74c3c;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .remove-btn:hover {
            background-color: #c0392b;
        }

        .submit-btn {
            background-color: #3498db;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #2980b9;
        }

        .footer-table td:first-child {
            border: none;
            background: none;
        }

        .footer-table td:nth-child(2) {
            background-color: #ecf0f1;
            font-weight: bold;
            color: #2c3e50;
        }
    </style>
@endpush

@push('script')
    <script>
        let rowCount = 1;

        function addMatchRow() {
            const table = document.getElementById('predictionTable');
            const newRow = document.createElement('tr');
            newRow.className = 'match-row';
            newRow.setAttribute('data-index', rowCount);
            newRow.innerHTML = `
                <td><input type="text" name="matches[${rowCount}][country]" class="input-field" required></td>
                <td><input type="text" name="matches[${rowCount}][match]" class="input-field" required></td>
                <td><input type="text" name="matches[${rowCount}][prediction]" class="input-field" required></td>
                <td><input type="text" name="matches[${rowCount}][odd]" class="input-field" required></td>
                <td><button type="button" class="remove-btn" onclick="removeMatchRow(this)">Remove</button></td>
            `;
            table.appendChild(newRow);
            rowCount++;
            updateRemoveButtons();
        }

        function removeMatchRow(button) {
            const row = button.closest('tr');
            row.remove();
            // Reindex remaining rows
            const rows = document.querySelectorAll('#predictionTable .match-row');
            rows.forEach((row, index) => {
                row.setAttribute('data-index', index);
                const inputs = row.querySelectorAll('input');
                inputs.forEach(input => {
                    const name = input.name.replace(/matches\[\d+\]/, `matches[${index}]`);
                    input.name = name;
                });
            });
            rowCount = rows.length;
            updateRemoveButtons();
        }

        function updateRemoveButtons() {
            const rows = document.querySelectorAll('#predictionTable .match-row');
            const removeButtons = document.querySelectorAll('.remove-btn');
            removeButtons.forEach(button => {
                button.disabled = rows.length <= 1;
                button.style.opacity = rows.length <= 1 ? '0.5' : '1';
            });
        }

        // Initialize remove button state on page load
        document.addEventListener('DOMContentLoaded', updateRemoveButtons);
    </script>

    <script>
        AnyTime.picker("matchdate", {
            format: "%d-%m-%Y",
            firstDOW: 1
        });

        $("#matchtime").AnyTime_picker({
            format: "%h:%i %p",
            firstDOW: 1
        });
    </script>
@endpush