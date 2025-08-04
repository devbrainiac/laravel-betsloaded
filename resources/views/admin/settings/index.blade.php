@extends('admin.layouts.app')

@section('panel')
<div class="content">
    <div class="row">
        <div class="col-md-12">
            <form action="{{route('admin.system.setting.general.update')}}" method="POST">
                @csrf
                <div class="card">
                    <div class="card-header">
                    </div>

                    <div class="card-body">
                        <div class="form-group has-label">
                            <label>Site Title *</label>
                            <input class="form-control" name="site_name" type="text" value="{{ $general->site_name }}"
                                required="true" />
                        </div>

                        <div class="form-group has-label">
                            <label>@lang('Currency')</label>
                            <input class="form-control" name="cur_text" type="text" value="{{ $general->cur_text }}"
                                required>
                        </div>
                        <div class="form-group has-label">
                            <label>@lang('Currency Symbol')</label>
                            <input class="form-control" name="cur_sym" type="text" value="{{ $general->cur_sym }}"
                                required>
                        </div>

                        <div class="form-group has-label">
                            <label>Timezone * </label>
                            <select class="form-control" name="timezone">
                                @foreach ($timezones as $key => $timezone)
                                    <option value="{{ @$key }}">{{ __($timezone) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn--primary w-100">
                            Submit
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>

    <div class="row mb-none-30">
        <div class="col-md-12 mb-30">
            <div class="card bl--5-primary">
                <div class="card-body">
                    <p class="text--primary">
                        @lang('If the logo and favicon are not changed after you update from this page, please') <span
                            class="text--danger">@lang('clear the cache')</span>
                        @lang('from your browser. As we keep the filename the same after the update, it may show the old image for the cache. usually, it works after clear the cache but if you still see the old logo or favicon, it may be caused by server level or network level caching. Please clear them too.')
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-12 mb-30">
            <div class="card">
                <div class="card-body">
                    <form action="{{route('admin.system.setting.logo.icon')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row justify-content-center">
                            <div class="form-group col-md-4 col-sm-6">
                                <label> @lang('Logo for Light Background')</label>
                                <x-image-uploader class="w-100" id="uploadLogo" name="logo" :imagePath="siteLogo() . '?' . time()" :size="false" :required="false" />
                            </div>
                            <div class="form-group col-md-4 col-sm-6">
                                <label> @lang('Logo for Dark Background')</label>
                                <x-image-uploader class="w-100" darkMode="true" id="uploadLogoDark" name="logo_dark"
                                    :imagePath="siteLogo('dark') . '?' . time()" :size="false" :required="false" />
                            </div>
                            <div class="form-group col-md-4 col-sm-6">
                                <label> @lang('Favicon')</label>
                                <x-image-uploader class="w-100" id="uploadFavicon" name="favicon"
                                    :imagePath="siteFavicon() . '?' . time()" :size="false" :required="false" />
                            </div>
                        </div>
</br>
                        <button class="btn btn--primary w-100 h-45" type="submit">@lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>



</div>
@endsection