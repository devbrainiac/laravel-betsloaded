@extends('admin.layouts.app')

@section('panel')
<div class="content">
    <div class="row">

        <div class="col-lg-12">

        </br>

</br> </br>

        <button type="button" class="btn btn--primary btn-round text-white pull-right" data-toggle="modal" data-target="#tipModal"> <i
                            class="now-ui-icons ui-1_simple-add"></i> Add Tips </button>
                    

                    </br> </br>
                    </br>

            <div class="card b-radius--10 ">

                <div class="card-body p-0">

                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
<tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Actions</th>
                </tr>
                            </thead>
                            <tbody>
                               @forelse ($tips as $tip)
                    <tr>
                        <td>{{ $tip->name }}</td>
                        <td>{{ $tip->slug }}</td>
                        <td>
                            <form action="{{ route('tips.destroy', $tip) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Are you sure you want to delete this tip?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No tips found.</td>
                    </tr>
                @endforelse

                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
               
            </div><!-- card end -->
        </div>


    </div>
</div>



<!-- Modal -->
        <div class="modal fade" id="tipModal" tabindex="-1" aria-labelledby="tipModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tipModalLabel">Add New Tip</h5>
                        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('tips.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="name" class="form-label">Tip Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save Tip</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        
<x-confirmation-modal />


@endsection



@push('script')
@endpush