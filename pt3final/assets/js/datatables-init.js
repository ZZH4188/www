$(document).ready(function () {

    $('.project-datatable').each(function () {

        // PHP renders one merged placeholder row when a list has no records.
        // Let DataTables draw its own empty state instead of indexing that row.
        const body = this.tBodies[0];
        let emptyMessage = 'No data available in table';
        if (body && body.rows.length === 1) {
            const row = body.rows[0];
            if (row.cells.length === 1 && row.cells[0].colSpan > 1) {
                emptyMessage = row.cells[0].textContent.trim() || emptyMessage;
                row.remove();
            }
        }

        $(this).DataTable({
            language: { emptyTable: emptyMessage },

            paging: true,

            searching: true,

            ordering: true,

            info: true,

            pageLength: 10,

            layout: {

                topStart: 'pageLength',

                topEnd: [
                    {
                        buttons: [
                            {
                                extend: 'excelHtml5',

                                text: 'Export to Excel',

                                className: 'btn btn-success',

                                exportOptions: {
                                    columns: ':not(.no-export)',

                                    modifier: {
                                        search: 'applied',
                                        order: 'applied'
                                    }
                                }
                            }
                        ]
                    },

                    'search'
                ],

                bottomStart: 'info',

                bottomEnd: 'paging'
            },

            columnDefs: [
                {
                    targets: 'no-export',
                    orderable: false,
                    searchable: false
                }
            ]

        });

    });

});