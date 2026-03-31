@extends('layouts.app')

@section('title', 'Quản lý sản phẩm')

@section('content')
    <div class="card hero-card shadow-sm mb-4">
        <div class="card-body p-4">
            <h1 class="h3 mb-0">Hệ thống quản lý sản phẩm</h1>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Dữ liệu chưa hợp lệ:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card summary-card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Tổng sản phẩm</p>
                    <h2 class="h4 mb-0">{{ $summary['totalProducts'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Tổng tồn kho</p>
                    <h2 class="h4 mb-0">{{ $summary['totalQuantity'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card shadow-sm h-100 border-warning">
                <div class="card-body">
                    <p class="text-muted mb-2">Sắp hết hàng (&lt;5)</p>
                    <h2 class="h4 mb-0">{{ $summary['lowStock'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card shadow-sm h-100 border-danger">
                <div class="card-body">
                    <p class="text-muted mb-2">Hết hàng</p>
                    <h2 class="h4 mb-0">{{ $summary['outOfStock'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0">Thêm sản phẩm</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Tên sản phẩm</label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Ví dụ: Bàn phím cơ">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Giá</label>
                            <input type="number" id="price" name="price" min="0" step="0.01" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" placeholder="1000000">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Số lượng</label>
                            <input type="number" id="quantity" name="quantity" min="0" step="1" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity') }}" placeholder="10">
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label">Danh mục</label>
                            <input type="text" id="category" name="category" class="form-control @error('category') is-invalid @enderror" value="{{ old('category') }}" placeholder="Điện tử">
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">+ Thêm sản phẩm</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <h2 class="h5 mb-1">Danh sách sản phẩm</h2>
                        <small class="text-muted">Tìm kiếm theo tên và theo dõi trạng thái tồn kho.</small>
                    </div>

                    <form action="{{ route('products.index') }}" method="GET" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Nhập tên sản phẩm">
                        <button type="submit" class="btn btn-outline-primary">Tìm</button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Làm mới</a>
                    </form>
                </div>

                <div class="card-body">
                    @if ($products->isEmpty())
                        <div class="alert alert-warning mb-0">Không tìm thấy sản phẩm phù hợp.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Tên</th>
                                        <th>Danh mục</th>
                                        <th>Giá</th>
                                        <th>Tồn kho</th>
                                        <th>Trạng thái</th>
                                        <th class="text-end">Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($products as $product)
                                        <tr>
                                            <td>{{ $product->id }}</td>
                                            <td>
                                                <strong>{{ $product->name }}</strong>
                                                <div class="small text-muted">Cập nhật: {{ $product->updated_at?->format('d/m/Y H:i') }}</div>
                                            </td>
                                            <td>{{ $product->category }}</td>
                                            <td>{{ number_format((float) $product->price, 0, ',', '.') }} đ</td>
                                            <td style="max-width: 140px;">
                                                <form action="{{ route('products.updateStock', $product) }}" method="POST" class="d-flex gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" name="quantity" min="0" class="form-control form-control-sm" value="{{ $product->quantity }}">
                                                    <button type="submit" class="btn btn-sm btn-outline-success">Lưu</button>
                                                </form>
                                            </td>
                                            <td>
                                                <span class="badge text-bg-{{ $product->statusClass() }}">{{ $product->statusLabel() }}</span>
                                            </td>
                                            <td class="text-end">
                                                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
