<div class="row mb-3">
    <div class="col-xl-12 col-md-12">
        <div class="card shadow-sm border-0" style="background: #EDEADE;">
            <div class="card-header border-0 fw-bold d-flex align-items-center py-3">
                <i class="fas fa-users me-2"></i> System Users
            </div>
            <div class="card-body p-0">
                <table class="table table-borderless table-hover mb-0">
                    <tbody>
                        <tr class="border-bottom">
                            <td class="py-3 fw-semibold">Employees</td>
                            <td class="py-3 text-end">{{ $totalEmployees ?? 0 }}</td>
                        </tr>
                        <tr>
                            <td class="py-3 fw-semibold">Managers</td>
                            <td class="py-3 text-end">{{ $totalManagers ?? 0 }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
