@extends('theme.backend.master')
@section('title', 'Reviews - Josmart Technologies')
@section('content')
<div class="content">
    <!-- Start Content-->
    <div class="container-xxl">
        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Reviews</h4>
            </div>

            <div class="text-end">
                <ol class="breadcrumb m-0 py-0">
                    <li class="breadcrumb-item"><i class="mdi mdi-home-circle align-middle"></i><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Reviews</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">All Reviews</h5>
                    </div><!-- end card header -->
                    <div class="card-body">
                        <table id="datatable" class="table table-bordered dt-responsive table-responsive w-100">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Reviewer Name</th>
                                <th>Designation</th>
                                <th>Content</th>
                                <th>Image</th>
                                <th>Avatar</th>
                                <th>Actions</th>
                            </tr>
                            </thead>

                            <tbody>
                            @foreach($reviews as $review)
                                <tr>
                                    <td>{{ $review->id }}</td>
                                    <td>{{ $review->reviewer_name }}</td>
                                    <td>{{ $review->designation }}</td>
                                    <td>{{ $review->content }}</td>
                                    <td><img src="{{ asset('/uploads/reviews/images/'. $review->image) }}" alt="Image" width="80" height="50"></td>
                                    <td><img src="{{ asset('/uploads/reviews/avatars/'.$review->avatar) }}" alt="Avatar" width="50" height="50"></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <a href="{{ route('reviews.edit', $review->id) }}" class="ps-0 border-0 bg-transparent lh-1 position-relative top-2"
                                                    title="Edit review"><i data-feather="edit" style="font-size:20px"></i></a>
                                            <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" id="delete" class="ps-0 border-0 bg-transparent lh-1 position-relative top-2 text-danger"
                                                    title="Delete review"><i data-feather="trash-2" style="font-size:20px"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
    <!-- content -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('#datatable').DataTable();
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).on('click', '#delete', function(e) {
        e.preventDefault();
        const button = $(this).attr('submit');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = link;
            }
        })
    });
</script>
@endsection
