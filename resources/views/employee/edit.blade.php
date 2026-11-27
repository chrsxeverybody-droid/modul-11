
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    @vite('resources/sass/app.scss')
</head>
<body>

    <nav class="navbar navbar-expand-md navbar-dark bg-primary">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand mb-0 h1">
                <i class="bi-hexagon-fill me-2"></i> Data Master
            </a>

            <a href="{{ route('employees.index') }}" class="nav-link text-white">
                Employee List
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <h4 class="mb-3">{{ $pageTitle }}</h4>
                <hr>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('employees.update', ['employee' => $employee->id]) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text"
                            name="firstName"
                            class="form-control"
                            placeholder="Enter First Name"
                            value="{{ old('firstName', $employee->firstname) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text"
                            name="lastName"
                            class="form-control"
                            placeholder="Enter Last Name"
                            value="{{ old('lastName', $employee->lastname) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter Email"
                            value="{{ old('email', $employee->email) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Age</label>
                        <input type="number"
                            name="age"
                            class="form-control"
                            placeholder="Enter Age"
                            value="{{ old('age', $employee->age) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Position</label>

                        <select name="position" class="form-select">
                            @foreach ($positions as $position)
                                <option value="{{ $position->id }}"
                                    {{ old('position', $employee->position_id) == $position->id ? 'selected' : '' }}>
                                    {{ $position->code }} - {{ $position->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <a href="{{ route('employees.index') }}"
                            class="btn btn-outline-dark w-50">
                            <i class="bi-arrow-left-circle me-1"></i>
                            Cancel
                        </a>

                        <button type="submit"
                            class="btn btn-dark w-50">
                            <i class="bi-check-circle me-1"></i>
                            Save Changes
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    @vite('resources/js/app.js')
</body>
</html>
