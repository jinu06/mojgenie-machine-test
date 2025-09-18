<div id="statement-tab" class="tabs hidden">
    <div class="w-full lg:w-1/2 mx-auto">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-blue-50 px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-600">
                    Statement of account
                </h2>
            </div>

            <!-- Card Content -->

            <div class="p-6">
                <div class="overflow-x-auto">
                    <table id="statements-table">
                        <thead>
                            <tr>
                                <th>
                                    DATETIME</th>
                                <th>
                                    AMOUNT</th>
                                <th>
                                    TYPE</th>
                                <th>
                                    DETAILS</th>
                                <th>
                                    BALANCE</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data rows will be populated here -->
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>


@push('js')
    <script>
        $(document).ready(function() {
            $('#statements-table').DataTable({
                processing: true,
                serverSide: true,
                searching: false, // Disable search
                ordering: false, // Disable sorting
                lengthChange: false,
                ajax: "{{ route('statements') }}",
                columns: [{
                        data: 'date'
                    },
                    {
                        data: 'type'
                    },
                    {
                        data: 'amount'
                    },
                    {
                        data: 'details'
                    },
                    {
                        data: 'balance'
                    }
                ],
                pageLength: 10,
                responsive: true
            });
        });
    </script>
@endpush
