@extends('layouts.app')


@section('content')
    <div class="card rounded-1 mt-3 border-0 shadow-sm">
        <div class="card-body p-md-5 p-4">
            <div class="mb-5">
                <h5 class="fw-bold mb-1" style="color: #0f172a;">Add Account Forms</h5>
                <p class="text-muted small mb-0">Please <span style="color: #d8719c;">.fill-all</span> input form with right
                    value.</p>
            </div>

            <form action="{{ url('/admin/users') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Name</label>
                    <div class="input-group">
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror py-3" placeholder="Afgan"
                            style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem;">
                        @error('name')
                            <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Email</label>
                    <div class="input-group">
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror py-3" placeholder="afgan@gmail.com"
                            style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem;">
                        @error('email')
                            <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-5">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Role</label>
                    <div class="input-group">
                        <select name="role" class="form-select @error('role') is-invalid @enderror py-3"
                            style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem;">
                            <option value="">Select Role</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>admin</option>
                            <option value="operator" {{ old('role') == 'operator' ? 'selected' : '' }}>operator</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-5 gap-3">
                    <a href="{{ url('/admin/users') }}" class="btn text-dark px-4 py-2"
                        style="background-color: #9ca3af; font-weight: 500;">Cancel</a>
                    <button type="submit" class="btn px-4 py-2 text-white"
                        style="background-color: #7b61ff; font-weight: 500;">Submit</button>
                </div>
            </form>
        </div>
    </div>
@endsection
