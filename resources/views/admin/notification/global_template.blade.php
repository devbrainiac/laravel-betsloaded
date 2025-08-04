@extends('admin.layouts.app')

@section('panel')
<div class="content">
<div class="row">
        <div class="col-md-12">
            <div class="card overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive table-responsive--sm">
                        <table class=" table align-items-center table--light">
                            <thead>
                                <tr>
                                    <th>@lang('Short Code') </th>
                                    <th>@lang('Description')</th>
                                </tr>
                            </thead>
                            <tbody class="list">
                            <tr>
                            <td><span class="short-codes">@{{fullname}}</span></td>
                            <td>@lang('Full Name of User')</td>
                        </tr>
                        <tr>
                            <td><span class="short-codes">@{{username}}</span></td>
                            <td>@lang('Username of User')</td>
                        </tr>
                        <tr>
                            <td><span class="short-codes">@{{message}}</span></td>
                            <td>@lang('Message')</td>
                        </tr>
                                @foreach ($general->global_shortcodes as $shortCode => $codeDetails)
                                    <tr>
                                        <td><span class="short-codes">@{{ @php echo $shortCode @endphp }}</span></td>
                                        <td>{{ __($codeDetails) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card mt-5">
                <div class="card-body">


                    <form action="{{ route('admin.setting.notification.global.update') }}" method="POST">
                        @csrf
                        <div class="row">

                        <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email_from_name" class="required">Email Sent From - Name </label>
                                    <input type="text" class="form-control " placeholder="Email address" name="email_from_name" value="{{ $general->email_from_name }}" required="" id="email_from_name">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email_from" class="required">Email Sent From - Email </label>
                                    <input type="text" class="form-control " placeholder="Email address" name="email_from" value="{{ $general->email_from }}" required="" id="email_from">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                <label>@lang('Email Body') </label>
                                    <textarea name="email_template" rows="10" class="form-control emailTemplateEditor" id="htmlInput" placeholder="@lang('Your email template')">{{ $general->email_template }}</textarea>
                                </div>
                            </div>
                           
                            <div class="col-md-6">
                                <div id="previewContainer">
                                    <label>&nbsp;</label>
                                    <iframe id="iframePreview" src=""></iframe>
                                </div>
                            </div>


                        </div>

</br>

                        <button class="btn w-100 btn--primary h-45" type="submit">@lang('Submit')</button>
                    </form>
                </div>
            </div><!-- card end -->
        </div>

    </div>
</div>
@endsection

@push('style')
<style>
        #iframePreview {
            width: 100%;
            height: 400px;
            border: none;
        }

        .emailTemplateEditor {
            height: 400px;
        }
    </style>

@endpush


@push('script')
<script>
        var iframe = document.getElementById('iframePreview');
        $(".emailTemplateEditor").on('input', function() {
            var htmlContent = document.getElementById('htmlInput').value;
            iframe.src = 'data:text/html;charset=utf-8,' + encodeURIComponent(htmlContent);
        }).trigger('input');
    </script>
@endpush