@extends('layouts.app')

@section('title', 'Manage FAQs')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('admin.sidebar')

        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="card">
                <div class="card-header">
                    <h3>Manage FAQs</h3>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFaqModal">
                        Add New FAQ
                    </button>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Category</th>
                                    <th>Question</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="sortable">
                                @foreach($faqs as $faq)
                                <tr data-id="{{ $faq->id }}">
                                    <td>{{ $faq->id }}</td>
                                    <td>{{ $faq->category->name ?? 'N/A' }}</td>
                                    <td>{{ Str::limit($faq->question, 50) }}</td>
                                    <td class="order-col">{{ $faq->order }}</td>
                                    <td>
                                        <span class="badge bg-{{ $faq->status ? 'success' : 'danger' }}">
                                            {{ $faq->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-info edit-faq" 
                                                data-id="{{ $faq->id }}"
                                                data-category="{{ $faq->faq_category_id }}"
                                                data-question="{{ $faq->question }}"
                                                data-answer="{{ $faq->answer }}"
                                                data-order="{{ $faq->order }}"
                                                data-status="{{ $faq->status ? 1 : 0 }}">
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.faq.delete', $faq) }}" method="POST" style="display:inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Add FAQ Modal -->
<div class="modal fade" id="addFaqModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.faq.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Category</label>
                        <select name="faq_category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Question</label>
                        <input type="text" name="question" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Answer</label>
                        <textarea name="answer" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Order</label>
                        <input type="number" name="order" class="form-control" value="0">
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save FAQ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit FAQ Modal -->
<div class="modal fade" id="editFaqModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editFaqForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Category</label>
                        <select name="faq_category_id" id="edit_category" class="form-control" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Question</label>
                        <input type="text" name="question" id="edit_question" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Answer</label>
                        <textarea name="answer" id="edit_answer" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Order</label>
                        <input type="number" name="order" id="edit_order" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" id="edit_status" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update FAQ</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script>
$(document).ready(function() {
    $("#sortable").sortable({
        update: function(event, ui) {
            var order = {};
            $('#sortable tr').each(function(index) {
                order[$(this).data('id')] = index;
                $(this).find('.order-col').text(index);
            });
            
            $.ajax({
                url: "{{ route('admin.faq.update-order') }}",
                type: 'POST',
                data: {
                    order: order,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if(response.success) {
                        alert('Order updated successfully!');
                    }
                }
            });
        }
    });

    $(document).on('click', '.edit-faq', function() {
        var $btn = $(this);
        var id = $btn.data('id');
        var category = String($btn.data('category'));
        var question = $btn.attr('data-question') || '';
        var answer = $btn.attr('data-answer') || '';
        var order = $btn.data('order');
        var status = String($btn.data('status'));

        $('#edit_category').val(category);
        $('#edit_question').val(question);
        $('#edit_answer').val(answer);
        $('#edit_order').val(order);
        $('#edit_status').val(status === '1' || status === 'true' ? '1' : '0');

        var updateUrl = "{{ route('admin.faq.update', ['faq' => '__FAQ_ID__']) }}".replace('__FAQ_ID__', id);
        $('#editFaqForm').attr('action', updateUrl);

        var editModalEl = document.getElementById('editFaqModal');
        if (editModalEl && window.bootstrap && window.bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(editModalEl).show();
        }
    });
});
</script>
@endpush
@endsection
