@extends('admin.layouts.app')
@section('panel')

<div class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">

                </br>

                <div class="card-header">
                    <a class="btn btn--primary btn-round text-white pull-right" href="{{route('admin.post.add')}}"> <i
                            class="now-ui-icons ui-1_simple-add"></i> New Post </a>
                    <h4 class="card-title">Blog Posts</h4>
                    <div class="col-12 mt-2">
                    </div>
                </div>


                <div class="card-body">
                    <div class="toolbar">
                    </div>
                    <table id="datatable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Feature Image</th>
                                <th scope="col">Tags</th>
                                <th scope="col">Creation Date</th>
                                <th class="disabled-sorting text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($posts as $post)
                                                        <tr>
                                                            <td>{{ @$post->title }}</td>
                                                            <td>
                                                                <img src="{{ asset(getFilePath('blog') . '/' . $post->image) }}" alt=""
                                                                    style="max-width: 130px;">
                                                            </td>

                                                            <td>
                                                                @php
                                                                    $keywords = json_decode($post->meta_keywords, true);
                                                                @endphp

                                                                @if(!empty($keywords))
                                                                    @foreach($keywords as $index => $keyword)
                                                                        <span class="badge badge-default"
                                                                            style="border: 0px; background-color: {{ getBadgeColor($index) }}">
                                                                            {{ $keyword['value'] }}
                                                                        </span>
                                                                    @endforeach
                                                                @else
                                                                    <span class="badge badge-default" style="border: 0px; background-color: #adb5bd">No
                                                                        Tags</span>
                                                                @endif
                                                            </td>


                                                            <td> {{ showDateTime($post->created_at) }}
                                                                <br>
                                                                {{ diffForHumans($post->created_at) }}
                                                            </td>
                                                            <td class="text-right">
                                                                <a type="button" href="{{route('admin.post.edit', $post->id)}}" rel="tooltip"
                                                                    class="btn btn--success btn-icon btn-sm " data-original-title="" title="">
                                                                    <svg class="now-ui-icons" xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24">
                                                                        <path fill="currentColor" fill-rule="evenodd"
                                                                            d="M21.455 5.416a.75.75 0 0 1-.096.943l-9.193 9.192a.75.75 0 0 1-.34.195l-3.829 1a.75.75 0 0 1-.915-.915l1-3.828a.8.8 0 0 1 .161-.312L17.47 2.47a.75.75 0 0 1 1.06 0l2.829 2.828a1 1 0 0 1 .096.118m-1.687.412L18 4.061l-8.518 8.518l-.625 2.393l2.393-.625z"
                                                                            clip-rule="evenodd" />
                                                                        <path fill="currentColor"
                                                                            d="M19.641 17.16a44.4 44.4 0 0 0 .261-7.04a.4.4 0 0 1 .117-.3l.984-.984a.198.198 0 0 1 .338.127a46 46 0 0 1-.21 8.372c-.236 2.022-1.86 3.607-3.873 3.832a47.8 47.8 0 0 1-10.516 0c-2.012-.225-3.637-1.81-3.873-3.832a46 46 0 0 1 0-10.67c.236-2.022 1.86-3.607 3.873-3.832a48 48 0 0 1 7.989-.213a.2.2 0 0 1 .128.34l-.993.992a.4.4 0 0 1-.297.117a46 46 0 0 0-6.66.255a2.89 2.89 0 0 0-2.55 2.516a44.4 44.4 0 0 0 0 10.32a2.89 2.89 0 0 0 2.55 2.516c3.355.375 6.827.375 10.183 0a2.89 2.89 0 0 0 2.55-2.516" />
                                                                    </svg>
                                                                </a>
                                                                <button class="btn btn--danger btn-icon btn-sm confirmationBtn" data-question="@lang('Are you sure you want to delete this post?')" 
                                                                data-action="{{ route('admin.post.delete', $post->id) }}">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                                            viewBox="0 0 24 24">
                                                                            <path fill="currentColor"
                                                                                d="M7 21q-.825 0-1.412-.587T5 19V6H4V4h5V3h6v1h5v2h-1v13q0 .825-.587 1.413T17 21zm2-4h2V8H9zm4 0h2V8h-2z" />
                                                                        </svg>
                                                                    </button>                                                            </td>
                                                        </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- end content-->
            </div>
        </div>
    </div>
</div>

<x-confirmation-modal />

@endsection


@push('script')

    <script>
        $(document).ready(function () {
           $('#datatable').DataTable({
                "pagingType": "full_numbers",
                "lengthMenu": [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search records",
                }

            });

            var table = $('#datatable').DataTable();
        });
    </script>

@endpush