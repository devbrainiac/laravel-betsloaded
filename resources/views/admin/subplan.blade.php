@extends('admin.layouts.app')

@section('panel')
<div class="content">
    <div class="row">

        <div class="col-lg-12">

        </br>

</br> </br>

        <button class="btn btn--primary btn-round text-white pull-right addBtn"> <i
                            class="now-ui-icons ui-1_simple-add"></i> Add Package </button>
                    

                    </br> </br>
                    </br>

            <div class="card b-radius--10 ">

                <div class="card-body p-0">

                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Price')</th>
                                    <th>@lang('Duration')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($plans as $plan)
                                                                <tr>

                                                                    <td>
                                                                        <span class="fw-bold">{{ @$plan->name }}</span>
                                                                    </td>

                                                                    <td>{{ showAmount($plan->price) }}</td>

                                                                    <td>{{ ucfirst($plan->duration) }}</td>

                                                                    <td data-label="Action">
                                                                        <div class="button--group">
                                                                            
                                                                        <button type="button" class="btn btn-sm btn-outline--primary editBtn"
    data-plan='{!! json_encode([
        "id" => $plan->id,
        "name" => $plan->name,
        "duration" => $plan->duration,
        "price" => $plan->price,
        "features" => json_decode($plan->features, true),
        "created_at" => $plan->created_at,
        "updated_at" => $plan->updated_at
    ]) !!}'>
    <i class="las la-pen"></i> Edit
</button>



                                                                            <button class="btn btn-sm btn-outline--danger confirmationBtn"
                                                                                data-question="Are you sure to delete this package?"
                                                                                data-action="{{route('admin.subplan.delete', $plan->id)}}">
                                                                                <i class="la la-trash"></i> Delete </button>
                                                                        </div>
                                                                    </td>


                                                                </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
                @if ($plans->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($plans) }}
                    </div>
                @endif
            </div><!-- card end -->
        </div>


    </div>
</div>



<div id="modal" class="modal fade">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content ">
            <div class="modal-header">
                <h5 class="modal-title">Add Package</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="las la-times"></i></span>
                </button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Duration</label>
                                <select name="duration" class="form-control" required>
                                    <option value="">Select One</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Price</label>
                                <div class="input-group">
                                    <input type="number" step="any" class="form-control" name="price" required>
                                    <span class="input-group-text">{{ $general->cur_sym}}</span>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Features</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="features[]">
                                    <button class="input-group-text bg--success border-0 extraFeatures" type="button"><i
                                            class="las la-plus"></i></button>
                                </div>
                            </div>
                            <div class="featureList"></div>
                            <div class="col-md-12">
                                <div id="featuresContainer"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary w-100 h-45">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<x-confirmation-modal />


@endsection



@push('script')
<script>
    (function ($) {
        'use strict';
        $(document).on('click', ".editBtn", function () {
            var modal = $('#modal');
            var form = modal.find('form');
            var packageData = $(this).data('plan');
            var features = packageData.features;
            console.log(features);
            modal.find('.feature-list').empty();
            var action = "{{ route('admin.subplan.edit', ':id') }}";
            modal.find('input[name=name]').val(packageData.name);
            modal.find('input[name=price]').val(Number(packageData.price));
            modal.find('select[name=duration]').val(packageData.duration);
            modal.find('input[name="features[]"]').val(features[0])

            let html = ``;

            $(".featureList").empty();
            $("body .featureListFirst").find(`input`).val("");
            features?.forEach(function (feature, index) {
                if (index != 0) {
                    html += `<div class="form-group">
                                <div class="input-group">
                                    <input type="text" class="form-control" value="${feature}" name="features[]">
                                    <button class="input-group-text bg--danger border-0 featuresDelete" type="button"><i class="las la-times"></i></button>
                                </div>
                            </div>`;
                }
            });

            $(".featureList").append(html);

            form.attr('action', action.replace(":id", packageData.id));
            modal.find(`.modal-title`).text(`Edit Package`);
            modal.modal('show');
        });

        $('.addBtn').on('click', function () {
            let modal = $('#modal');
            let form = modal.find(`form`);
            $(".featureList").empty();
            $("body .featureListFirst").find(`input`).val("");

            modal.find(`.modal-title`).text(`Add Package`);
            form.attr('action', "{{ route('admin.subplan.store') }}");
            form.trigger('reset');
            modal.modal('show');
        });

        $('.extraFeatures').on('click', function () {
            $(".featureList").append(`
            <div class="form-group">
                <div class="input-group">
                    <input type="text" class="form-control" name="features[]">
                    <button class="input-group-text bg--danger border-0 featuresDelete" type="button"><i class="las la-times"></i></button>
                </div>
            </div>
         `)
        });

        $(document).on('click', '.featuresDelete', function () {
            $(this).closest('.form-group').remove();
        });
    })(jQuery)
</script>
@endpush