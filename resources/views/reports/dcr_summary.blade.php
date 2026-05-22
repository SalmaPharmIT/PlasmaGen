@extends('include.dashboardLayout')

@section('title', 'Reports')

@section('content')

<div class="pagetitle">
  <h1>DCR Summary</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="{{ route('reports.dcr_summary') }}">Reports</a>
      </li>
      <li class="breadcrumb-item active">View</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <div class="card">
        <div class="card-body">

          <h5 class="card-title mb-4">View DCR Details</h5>

          <!-- Filters -->
          <div class="row mb-4 align-items-end">

            <!-- Executives -->
            <div class="col-md-6">
              <label for="collectingAgentDropdown" class="form-label">Executives</label>

              <select id="collectingAgentDropdown"
                      class="form-select select2"
                      name="collecting_agent_id[]"
                      multiple>
                <option value="">Choose Executives</option>
              </select>
            </div>

            <!-- DCR Status -->
            <div class="col-md-6">
              <label for="dcrStatusDropdown" class="form-label">DCR Status</label>

              <select id="dcrStatusDropdown"
                      class="form-select select2"
                      multiple>

                {{-- <option value="pending">Pending</option> --}}
                <option value="dcr_submitted">DCR Submitted</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
                <option value="accepted">Accepted</option>

              </select>
            </div>

            <!-- Date Range -->
            <div class="col-md-6 mt-2">
              <label for="dateRangePicker" class="form-label">
                Select Date Range
              </label>

              <input type="text"
                     id="dateRangePicker"
                     class="form-control"
                     placeholder="YYYY-MM-DD - YYYY-MM-DD" />
            </div>

            <!-- Submit -->
            <div class="col-md-3  mt-2 d-flex align-items-end">
              <button id="filterButton"
                      class="btn btn-success w-100">
                <i class="bi bi-filter me-1"></i>
                Submit
              </button>
            </div>

            <!-- Export -->
            <div class="col-md-3  mt-2 d-flex align-items-end">
              <button id="exportButton"
                      class="btn btn-info w-100">
                <i class="bi bi-download me-1"></i>
                Export
              </button>
            </div>

          </div>

          <!-- Table -->
          <div class="table-responsive">
            <table id="userWiseDCRSummaryTable"
                   class="table table-striped table-bordered">

              <thead></thead>
              <tbody></tbody>

            </table>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

@endsection

@push('styles')

<style>

.table-responsive {
    overflow-x: auto;
}

.table td,
.table th {
    word-wrap: break-word;
    white-space: normal;
}

</style>

@endpush

@push('scripts')

<!-- Dependencies -->
<script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<script src="https://cdn.datatables.net/buttons/2.3.5/js/dataTables.buttons.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.3.5/js/buttons.html5.min.js"></script>

<script>

$(function () {

    // =========================================================
    // Date Range Picker
    // =========================================================

    $('#dateRangePicker').daterangepicker({
        locale: {
            format: 'YYYY-MM-DD'
        },
        autoUpdateInput: false,
        opens: 'right'
    })

    .on('apply.daterangepicker', function (ev, picker) {

        $('#dateRangePicker').val(
            picker.startDate.format('YYYY-MM-DD') +
            ' - ' +
            picker.endDate.format('YYYY-MM-DD')
        );
    })

    .on('cancel.daterangepicker', function () {

        $('#dateRangePicker').val('');

    });


    // =========================================================
    // Load Executives
    // =========================================================

    function loadCollectingAgents() {

        $.get("{{ route('tourplanner.getCollectingAgents') }}", function (res) {

            if (!res.success) {
                return Swal.fire('Error', res.message, 'error');
            }

            const dd = $('#collectingAgentDropdown').empty();

            dd.append(new Option('Select All', 'all'));

            res.data.forEach(a => {

                dd.append(
                    new Option(
                        `${a.name} (${a.role.role_name})`,
                        a.id
                    )
                );

            });

            dd.trigger('change');
        });
    }

    loadCollectingAgents();

    // =========================================================
    // Default DCR Status Selection
    // =========================================================

    $('#dcrStatusDropdown').val([
        'approved',
        'rejected',
        'accepted'
    ]).trigger('change');


    // =========================================================
    // Select All Executives
    // =========================================================

    $('#collectingAgentDropdown').on('select2:select', function (e) {

        if (e.params.data.id === 'all') {

            const allIds = $(this)
                .find('option')
                .map((_, opt) => opt.value)
                .get()
                .filter(v => v && v !== 'all');

            $(this).val(allIds).trigger('change');
        }
    });


    // =========================================================
    // Headers
    // =========================================================

    const staticHeaders = [
        'SI.No.',
        'Executive',
        'TP',
        'Date',
        'TP Type',
        'Tour Plan',
        'Qty',
        'Remarks',
        'TP Status',
        'Mgr Status',
        'CA Status',
        'Avail Qty.',
        'Price'
    ];

    const transportTitles = [
        'Vehicle',
        'Driver',
        'Contact1',
        'Contact2',
        'Email',
        'Remarks'
    ];

    const transportFields = [
        'vehicle_number',
        'driver_name',
        'contact_number',
        'alternative_contact_number',
        'email',
        'remarks'
    ];

    const visitTitles = [
        'Blood Bank',
        'Contact Person',
        'Mobile No.',
        'Email',
        'Address',
        'FFP Company',
        'Plasma Price',
        'Potential/Month',
        'Payment Terms',
        'Remarks',
        'Part A Price',
        'Part B Price',
        'Part C Price',
        'Include GST',
        'GST Rate',
        'Total Plasma Price'
    ];

    const visitFields = [
        'blood_bank_name',
        'sourcing_contact_person',
        'sourcing_mobile_number',
        'sourcing_email',
        'sourcing_address',
        'sourcing_ffp_company',
        'sourcing_plasma_price',
        'sourcing_potential_per_month',
        'sourcing_payment_terms',
        'sourcing_remarks',
        'sourcing_part_a_price',
        'sourcing_part_b_price',
        'sourcing_part_c_price',
        'include_gst',
        'gst_rate',
        'sourcing_total_plasma_price'
    ];


    // =========================================================
    // Filter Button
    // =========================================================

    let table;

    $('#filterButton').click(() => {

        const dateRange   = $('#dateRangePicker').val();
        const agents      = $('#collectingAgentDropdown').val();
        const dcrStatuses = $('#dcrStatusDropdown').val();

        if (!dateRange || !agents?.length) {

            return Swal.fire(
                'Warning',
                'Date range & executive required',
                'warning'
            );
        }

        $.post("{{ route('reports.getUserDCRSummary') }}", {

            _token: '{{ csrf_token() }}',
            dateRange,
            collectingAgent: agents,
            dcrStatus: dcrStatuses

        }, ({ success, data, message }) => {

            if (!success) {
                return Swal.fire('Error', message, 'error');
            }

            const maxVisits = Math.max(
                0,
                ...data.map(r => (
                    r.extendedProps.tour_plan_visits || []
                ).length)
            );

            // =====================================================
            // Table Header
            // =====================================================

            const $thead = $('#userWiseDCRSummaryTable thead').empty();

            const $r1 = $('<tr>');

            staticHeaders.forEach(h => {

                $r1.append(
                    $('<th>')
                        .text(h)
                        .attr('rowspan', 2)
                );
            });

            $r1.append(
                $('<th>')
                    .text('Transport Info')
                    .attr('colspan', transportTitles.length)
            );

            for (let i = 1; i <= maxVisits; i++) {

                $r1.append(
                    $('<th>')
                        .text(`Sourcing-${i}`)
                        .attr('colspan', visitTitles.length)
                );
            }

            $thead.append($r1);

            const $r2 = $('<tr>');

            transportTitles.forEach(t => {
                $r2.append($('<th>').text(t));
            });

            for (let i = 0; i < maxVisits; i++) {

                visitTitles.forEach(t => {
                    $r2.append($('<th>').text(t));
                });
            }

            $thead.append($r2);


            // =====================================================
            // Columns
            // =====================================================

            const cols = [];

            cols.push(

                {
                    data: null,
                    className: 'text-center',
                    render: (_d, _t, _r, meta) => meta.row + 1
                },

                {
                    data: null,
                    className: 'text-center',
                    render: r => r.extendedProps.collecting_agent_name || ''
                },

                {
                    data: 'title',
                    className: 'text-center'
                },

                {
                    data: 'visit_date',
                    className: 'text-center'
                },

                {
                    data: null,
                    className: 'text-center',
                    render: r => ({
                        1: 'Collection',
                        2: 'Sourcing',
                        3: 'Both'
                    }[r.extendedProps.tour_plan_type] || '')
                },

                {
                    data: 'title',
                    className: 'text-center'
                },

                {
                    data: null,
                    className: 'text-center',
                    render: r => r.extendedProps.quantity || ''
                },

                {
                    data: null,
                    className: 'text-center',
                    render: r => r.extendedProps.remarks || ''
                },

                {
                    data: null,
                    className: 'text-center',
                    render: r => r.extendedProps.status || ''
                },

                {
                    data: null,
                    className: 'text-center',
                    render: r => r.extendedProps.manager_status || ''
                },

                {
                    data: null,
                    className: 'text-center',
                    render: r => r.extendedProps.ca_status || ''
                },

                {
                    data: null,
                    className: 'text-center',
                    render: r => r.extendedProps.available_quantity || ''
                },

                {
                    data: null,
                    className: 'text-center',
                    render: r => r.extendedProps.price || ''
                }

            );


            // =====================================================
            // Transport Columns
            // =====================================================

            transportFields.forEach(f => {

                cols.push({

                    data: null,
                    className: 'text-left',

                    render: r =>
                        (r.extendedProps.transport_details || {})[f] || ''

                });
            });


            // =====================================================
            // Visit Columns
            // =====================================================

            for (let i = 0; i < maxVisits; i++) {

                visitFields.forEach(f => {

                    cols.push({

                        data: null,
                        className: 'text-left',

                        render: r => {

                            const v =
                                (r.extendedProps.tour_plan_visits || [])[i] || {};

                            let val = v[f];

                            if (f === 'include_gst') {
                                val = val == 1 ? 'Yes' : 'No';
                            }

                            return val != null ? val : '';
                        }
                    });
                });
            }


            // =====================================================
            // DataTable
            // =====================================================

            if ($.fn.DataTable.isDataTable('#userWiseDCRSummaryTable')) {
                table.destroy();
            }

            table = $('#userWiseDCRSummaryTable').DataTable({

                data,
                columns: cols,
                responsive: true,
                paging: true,

                buttons: [{
                    extend: 'excelHtml5',
                    title: 'User DCR Summary'
                }]
            });

        });

    });


    // =========================================================
    // Export
    // =========================================================

    $('#exportButton').click(() => {

        if (table) {
            table.button(0).trigger();
        }

    });

});

</script>

@endpush