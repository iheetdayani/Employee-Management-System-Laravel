<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Employee</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">

        <div class="container-fluid">

            <a class="navbar-brand" href="#">
                Employee System
            </a>

            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link active" href="#">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Employees
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            About
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>


    <!-- Main Container -->
    <div class="container mt-5">

        <div class="card shadow">

            <!-- Card Header -->
            <div class="card-header bg-primary text-white">

                <h3 class="mb-0">
                    Add Employee
                </h3>

            </div>


            <!-- Card Body -->
            <div class="card-body">

                <form action="{{ route('employees.store') }}" method="POST">

                    @csrf

                    <div class="row">


                        <!-- Employee Number -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Employee Number
                            </label>

                            <input type="number"
                                name="eno"
                                class="form-control"
                                value="{{ old('eno') }}"
                                placeholder="Enter employee number">

                            @error('eno')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Name -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Name
                            </label>

                            <input type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name') }}"
                                placeholder="Enter employee name">

                            @error('name')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Designation -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Designation
                            </label>

                            <select name="designation" class="form-select">

                                <option value="">
                                    Select Designation
                                </option>

                                <option value="Manager"
                                    {{ old('designation') == 'Manager' ? 'selected' : '' }}>
                                    Manager
                                </option>

                                <option value="Team Leader"
                                    {{ old('designation') == 'Team Leader' ? 'selected' : '' }}>
                                    Team Leader
                                </option>

                                <option value="Software Developer"
                                    {{ old('designation') == 'Software Developer' ? 'selected' : '' }}>
                                    Software Developer
                                </option>

                                <option value="HR Executive"
                                    {{ old('designation') == 'HR Executive' ? 'selected' : '' }}>
                                    HR Executive
                                </option>

                                <option value="Accountant"
                                    {{ old('designation') == 'Accountant' ? 'selected' : '' }}>
                                    Accountant
                                </option>

                            </select>

                            @error('designation')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Department -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Department
                            </label>

                            <select name="department" class="form-select">

                                <option value="">
                                    Select Department
                                </option>

                                <option value="IT"
                                    {{ old('department') == 'IT' ? 'selected' : '' }}>
                                    IT
                                </option>

                                <option value="HR"
                                    {{ old('department') == 'HR' ? 'selected' : '' }}>
                                    HR
                                </option>

                                <option value="Finance"
                                    {{ old('department') == 'Finance' ? 'selected' : '' }}>
                                    Finance
                                </option>

                                <option value="Marketing"
                                    {{ old('department') == 'Marketing' ? 'selected' : '' }}>
                                    Marketing
                                </option>

                                <option value="Sales"
                                    {{ old('department') == 'Sales' ? 'selected' : '' }}>
                                    Sales
                                </option>

                            </select>

                            @error('department')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Email -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input type="email"
                                name="Email"
                                class="form-control"
                                value="{{ old('Email') }}"
                                placeholder="Enter email">

                            @error('Email')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Date of Birth -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Date of Birth
                            </label>

                            <input type="date"
                                name="Dob"
                                class="form-control"
                                value="{{ old('Dob') }}">

                            @error('Dob')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Gender -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label d-block">
                                Gender
                            </label>

                            <div class="form-check form-check-inline">

                                <input class="form-check-input"
                                    type="radio"
                                    name="gender"
                                    value="M"
                                    {{ old('gender') == 'M' ? 'checked' : '' }}>

                                <label class="form-check-label">
                                    Male
                                </label>

                            </div>

                            <div class="form-check form-check-inline">

                                <input class="form-check-input"
                                    type="radio"
                                    name="gender"
                                    value="F"
                                    {{ old('gender') == 'F' ? 'checked' : '' }}>

                                <label class="form-check-label">
                                    Female
                                </label>

                            </div>

                            <br>

                            @error('gender')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Salary -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Salary
                            </label>

                            <input type="number"
                                name="salary"
                                class="form-control"
                                step="0.01"
                                value="{{ old('salary') }}"
                                placeholder="Enter salary">

                            @error('salary')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Joining Date -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Joining Date
                            </label>

                            <input type="date"
                                name="joining_date"
                                class="form-control"
                                value="{{ old('joining_date') }}">

                            @error('joining_date')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Status -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select name="status" class="form-select">

                                <option value="">
                                    Select Status
                                </option>

                                <option value="active"
                                    {{ old('status') == 'active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="Inactive"
                                    {{ old('status') == 'Inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                            @error('status')
                                <span class="text-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                    </div>


                    <!-- Buttons -->
                    <div class="mt-3">

                        <button type="submit"
                            class="btn btn-primary">
                            Save Employee
                        </button>

                        <a href="{{ route('employees.index') }}"
                            class="btn btn-secondary">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>

</html>

