@extends('layouts.app')


@section('content')
    <div class="card rounded-1 mt-3 border-0 shadow-sm">
        <div class="card-body p-md-5 p-4">
            <div class="mb-5">
                <h5 class="fw-bold mb-1" style="color: #0f172a;">Edit Item Forms</h5>
                <p class="text-muted small mb-0">Please <span style="color: #d8719c;">.fill-all</span> input form with right
                    value.</p>
            </div>

            <form action="{{ route('admin.items.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Name</label>
                    <div class="input-group">
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror py-3"
                            value="{{ old('name', $item->name) }}"
                            style="border-color: @error('name') #dc3545 @else #f1f5f9 @enderror; background-color: #fafafa; font-size: 0.95rem;">
                        @error('name')
                            <span class="input-group-text border-start-0 text-danger bg-white" style="border-color: #dc3545;"><i
                                    class="fa-regular fa-circle-exclamation"></i></span>
                            <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Category</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror select2"
                        data-placeholder="Pilih Category"
                        style="border-color: @error('category_id') #dc3545 @else #f1f5f9 @enderror; font-size: 0.95rem;">
                        <option></option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}"
                                {{ old('category_id', $item->category_id) == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback d-block mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Total</label>
                    <div class="input-group">
                        <input type="number" name="total" class="form-control @error('total') is-invalid @enderror py-3"
                            value="{{ old('total', $item->total) }}"
                            style="border-color: @error('total') #dc3545 @else #f1f5f9 @enderror; background-color: #fafafa; font-size: 0.95rem;">
                        <span class="input-group-text bg-light text-muted px-4"
                            style="border-color: #f1f5f9; background-color: #f1f5f9 !important;">item</span>
                        @error('total')
                            <span class="input-group-text border-start-0 text-danger bg-white" style="border-color: #dc3545;"><i
                                    class="fa-regular fa-circle-exclamation"></i></span>
                            <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-5">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">
                        New Broke Item <span style="color: #f5b041; font-size: 0.95rem;">(currently:
                            {{ $item->repair }})</span>
                    </label>
                    <div class="input-group">
                        <input type="number" name="new_broke_item"
                            class="form-control @error('new_broke_item') is-invalid @enderror py-3"
                            value="{{ old('new_broke_item', 0) }}"
                            style="border-color: @error('new_broke_item') #dc3545 @else #f1f5f9 @enderror; background-color: #fafafa; font-size: 0.95rem;">
                        <span class="input-group-text bg-light text-muted px-4"
                            style="border-color: #f1f5f9; background-color: #f1f5f9 !important;">item</span>
                        @error('new_broke_item')
                            <span class="input-group-text border-start-0 text-danger bg-white" style="border-color: #dc3545;"><i
                                    class="fa-regular fa-circle-exclamation"></i></span>
                            <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-5 gap-3">
                    <a href="{{ url('/admin/items') }}" class="btn text-dark px-4 py-2"
                        style="background-color: #9ca3af; font-weight: 500;">Cancel</a>
                    <button type="submit" class="btn px-4 py-2 text-white"
                        style="background-color: #7b61ff; font-weight: 500;">Update</button>
                </div>
            </form>
        </div>
    </div>
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('.select2').select2({
                    theme: 'bootstrap-5',
                    placeholder: $(this).data('placeholder'),
                    allowClear: true
                });
            });
        </script>
    @endpush
@endsection
