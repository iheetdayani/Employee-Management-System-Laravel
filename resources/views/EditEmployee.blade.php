```blade
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Employee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-primary navbar-dark">

        <div class="container-fluid">

            <a class="navbar-brand" href="#">
                Employee System
            </a>

            <div>
                <a href="{{ route('employees.index') }}"
                    class="btn btn-light">
                    Employee List
                </a>
            </div>

        </div>

    </nav>


    <!-- Main Container -->
    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header bg-warning">

                <h3 class="mb-0">
                    Edit Employee
                </h3>

            </div>


            <div class="card-body">

                <form action="{{ route('employees.update', $employee->id) }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row">


                        <!-- Employee Number -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Employee Number
                            </label>

                            <input type="number"
                                name="eno"
                                class="form-control"
                                value="{{ old('eno', $employee->eno) }}">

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
                                value="{{ old('name', $employee->name) }}">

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

                            <select name="designation"
                                class="form-select">

                                <option value="">
                                    Select Designation
                                </option>

                                <option value="Manager"
                                    {{ old('designation', $employee->designation) == 'Manager' ? 'selected' : '' }}>
                                    Manager
                                </option>

                                <option value="Team Leader"
                                    {{ old('designation', $employee->designation) == 'Team Leader' ? 'selected' : '' }}>
                                    Team Leader
                                </option>

                                <option value="Software Developer"
                                    {{ old('designation', $employee->designation) == 'Software Developer' ? 'selected' : '' }}>
                                    Software Developer
                                </option>

                                <option value="HR Executive"
                                    {{ old('designation', $employee->designation) == 'HR Executive' ? 'selected' : '' }}>
                                    HR Executive
                                </option>

                                <option value="Accountant"
                                    {{ old('designation', $employee->designation) == 'Accountant' ? 'selected' : '' }}>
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

                            <select name="department"
                                class="form-select">

                                <option value="">
                                    Select Department
                                </option>

                                <option value="IT"
                                    {{ old('department', $employee->department) == 'IT' ? 'selected' : '' }}>
                                    IT
                                </option>

                                <option value="HR"
                                    {{ old('department', $employee->department) == 'HR' ? 'selected' : '' }}>
                                    HR
                                </option>

                                <option value="Finance"
                                    {{ old('department', $employee->department) == 'Finance' ? 'selected' : '' }}>
                                    Finance
                                </option>

                                <option value="Marketing"
                                    {{ old('department', $employee->department) == 'Marketing' ? 'selected' : '' }}>
                                    Marketing
                                </option>

                                <option value="Sales"
                                    {{ old('department', $employee->department) == 'Sales' ? 'selected' : '' }}>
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
                                value="{{ old('Email', $employee->Email) }}">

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
                                value="{{ old('Dob', $employee->Dob ? $employee->Dob->format('Y-m-d') : '') }}">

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
                                    {{ old('gender', $employee->gender) == 'M' ? 'checked' : '' }}>

                                <label class="form-check-label">
                                    Male
                                </label>

                            </div>


                            <div class="form-check form-check-inline">

                                <input class="form-check-input"
                                    type="radio"
                                    name="gender"
                                    value="F"
                                    {{ old('gender', $employee->gender) == 'F' ? 'checked' : '' }}>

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
                                value="{{ old('salary', $employee->salary) }}">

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
                                value="{{ old('joining_date', $employee->joining_date ? $employee->joining_date->format('Y-m-d') : '') }}">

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

                            <select name="status"
                                class="form-select">

                                <option value="">
                                    Select Status
                                </option>

                                <option value="active"
                                    {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="Inactive"
                                    {{ old('status', $employee->status) == 'Inactive' ? 'selected' : '' }}>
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
                            class="btn btn-warning">
                            Update Employee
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
```
