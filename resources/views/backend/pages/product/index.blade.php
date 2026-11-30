@extends('backend.layout.app')
@section('title', 'Product | ' . Helper::getSettings('application_name') ?? 'Machine Tool Solution')
@section('content')
    <div class="container-fluid px-4">
        <h4 class="mt-2">Product Management</h4>

        <div class="card my-2">
            <div class="card-body pb-0">
                <form method="" id="filter_form">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <select name="category" class="form-control" id="category">
                                    <option value="">Select Category</option>
                                    @foreach ($category as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <select name="brand" class="form-control" id="brand">
                                    <option value="">Select Brand</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}">{{ $brand->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <input type="text" class="form-control" name="name" id="name"
                                    placeholder="Product Name">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <select name="status" class="form-control" id="status">
                                    <option value="">Select Status</option>
                                    <option value="1">Active</option>
                                    <option value="2">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group text-end mt-2">
                                <button type="submit" id="filterBtn" name="submit" class="btn btn-primary"><i
                                        class="feather icon-file mr-2"></i> Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card my-2">
            <form action="{{ route('admin.product.bulk.action') }}" method="POST" style="width: 100%;"
                id="bulk_option_form">
                <div class="card-header">
                    <div class="row ">
                        <div class="col-12 d-flex justify-content-between">
                            <div class="w-50 d-flex align-items-center justify-content-between">
                                <h5 class="w-50">Product List</h5>
                                <select name="bulk_action" id="bulkOption" class="form-control w-40 ms-1 me-1">
                                    <option value="">--Select Option First--</option>
                                    <option value="delete" onClick="confirm('Are you sure to delete ?')">Delete
                                        Selected Items</option>
                                </select>
                                <button type="button" class="btn btn-primary w-40" id="bulk_action_button"> Submit</button>
                            </div>
                            <div>
                                @if (Helper::hasRight('product.view'))
                                    <button type="button" class="btn btn-success" id="export_pdf_btn"><i
                                            class="fa-solid fa-file-pdf"></i> Export PDF</button>
                                @endif
                                @if (Helper::hasRight('product.create'))
                                    <button type="button" class="btn btn-primary btn-create-user create_form_btn"
                                        data-bs-toggle="modal" data-bs-target="#createModal"><i
                                            class="fa-solid fa-plus"></i> Add</button>
                                @endif
                                @if (Helper::hasRight('custom-field.view'))
                                    <a href="{{ route('admin.product.custom.field') }}" class="btn btn-info text-light">
                                        Custom Fields</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered" id="dataTable">
                        <thead>
                            <tr>
                                <th>
                                    <div class="form-check form-check-flat">
                                        <label class="form-check-label">
                                            <input id="select_all" type="checkbox" class="form-check-input"><i
                                                class="input-helper"></i>
                                        </label>
                                    </div>
                                </th>
                                <th>Code(SKU)</th>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Brand</th>
                                <th>Price</th>
                                <th>Discount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>
    <style>
        /* Action-column visibility toggle — vertically aligned with the buttons.
           Neutralizes Bootstrap's .form-check float/negative-margin layout. */
        #dataTable .visibility-toggle-wrap {
            display: inline-block;
            margin-right: 8px;
            vertical-align: middle;
        }

        #dataTable .visibility-toggle-wrap .form-check-input {
            float: none;
            margin: 0;
            width: 2em;
            vertical-align: middle;
            cursor: pointer;
        }

        #dataTable td .btn {
            vertical-align: middle;
        }
    </style>

    @include('backend.pages.product.modal')
    @push('footer')
        <script type="text/javascript">
            $('.create_category_select2').select2({
                dropdownParent: $('#createModal')
            });


            $('#createModal #meta_tag').select2({
                dropdownParent: $('#createModal'),
                tags: true,
                tokenSeparators: [',', ' '],
                width: "100%"
            });


            function getproduct(category = null, brand = null, name = null, status = null) {
                var table = jQuery('#dataTable').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ url('admin/product/get/list') }}",
                        type: 'GET',
                        data: {
                            'category': category,
                            'brand': brand,
                            'name': name,
                            'status': status
                        },
                    },
                    aLengthMenu: [
                        [25, 50, 100, 500, 5000, -1],
                        [25, 50, 100, 500, 5000, "All"]
                    ],
                    iDisplayLength: 25,
                    "order": [
                        [4, 'asc']
                    ],
                    columns: [{
                            data: 'checkbox',
                            name: 'checkbox',
                            "className": "text-center",
                            orderable: false,
                            searchable: false,
                        },
                        {
                            data: 'code',
                            name: 'code'
                        },
                        {
                            data: 'thumbnail',
                            name: 'thumbnail',
                            orderable: false,
                            searchable: false,
                            "className": "text-center"
                        },

                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'category_id',
                            name: 'category_id'
                        },
                        {
                            data: 'brand_id',
                            name: 'brand_id'
                        },
                        {
                            data: 'price',
                            name: 'price',
                            "className": "text-end"
                        },
                        {
                            data: 'discount_display',
                            name: 'discount_display',
                            "className": "text-center",
                            orderable: false
                        },
                        {
                            data: 'status',
                            name: 'status',
                            "className": "text-center"
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            "className": "text-center w-10"
                        },
                    ]
                });
            }
            getproduct();

            $(document).on('click', '#createProductBtn', function(e) {
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#createModal .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#createProductBtn').prop('disabled', true);
                    let key_features = $('#createProductForm #key_features').summernote('code');
                    let further_information = $('#createProductForm #further_information').summernote('code');
                    let meta_descriptions = $('#createProductForm #meta_descriptions').summernote('code');
                    let form = document.getElementById('createProductForm');
                    var formData = new FormData(form);
                    formData.append('key_features', key_features);
                    formData.append('further_information', further_information);
                    formData.append('meta_descriptions', meta_descriptions);

                    var filterable_checkbox = [];
                    $("#createProductForm .attributes_filterable").each(function() {
                        if ($(this).prop("checked") == true) {
                            filterable_checkbox.push(1);
                        } else {
                            filterable_checkbox.push(2);
                        }

                    });
                    formData.append('filterable_checkbox', filterable_checkbox);

                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#createProductForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            })
                            $('#dataTable').DataTable().destroy();
                            getproduct();
                            $("#createProductForm")[0].reset();
                            $('#createModal').modal('hide');
                            $('#createProductBtn').prop('disabled', false);
                        },
                        error: function(xhr) {
                            $('#createProductBtn').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#createProductForm .server_side_error').empty();
                            $('#createProductForm .server_side_error').html(
                                '<div class="alert alert-danger" role="alert">' + errorMessage +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                            );
                        },
                    })
                }
            })

            $(document).on('change', '#createModal .main_category', function(e) {
                e.preventDefault();
                let parent_id = $(this).val();
                $.ajax({
                    url: "{{ route('admin.product.get.subcategory') }}",
                    type: "GET",
                    data: {
                        id: parent_id
                    },
                    dataType: "json",
                    success: function(data) {
                        $('#createModal .create_category_select2').html(data.category);
                        $('.create_category_select2').select2({
                            dropdownParent: $('#createModal')
                        });
                    }
                });
            });

            $(document).on('change', '#editModal .main_category', function(e) {
                e.preventDefault();
                let parent_id = $(this).val();
                $.ajax({
                    url: "{{ route('admin.product.get.subcategory') }}",
                    type: "GET",
                    data: {
                        id: parent_id
                    },
                    dataType: "json",
                    success: function(data) {
                        $('#editModal .edit_category_select2').html(data.category);
                        $('.edit_category_select2').select2({
                            dropdownParent: $('#editModal')
                        });
                    }
                });
            });

            $(document).on('click', '#filterBtn', function(e) {
                e.preventDefault();
                let category = $('#filter_form #category').val();
                let brand = $('#filter_form #brand').val();
                let name = $('#filter_form #name').val();
                let status = $('#filter_form #status').val();

                $('#dataTable').DataTable().destroy();
                getproduct(category, brand, name, status);
            })

            $(document).on('click', '#export_pdf_btn', function(e) {
                e.preventDefault();
                let category = $('#filter_form #category').val();
                let brand = $('#filter_form #brand').val();
                let name = $('#filter_form #name').val();

                let url = "{{ route('admin.product.export.pdf') }}?" + $.param({
                    category: category,
                    brand: brand,
                    name: name
                });
                window.open(url, '_blank');
            })


            $(document).on('click', '#editProductBtn', function(e) {
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#editModal .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#editProductBtn').prop('disabled', true);
                    let key_features = $('#editProductForm #key_features').summernote('code');
                    let further_information = $('#editProductForm #further_information').summernote('code');
                    let meta_descriptions = $('#createProductForm #meta_descriptions').summernote('code');
                    let form = document.getElementById('editProductForm');
                    var formData = new FormData(form);
                    formData.append('key_features', key_features);
                    formData.append('further_information', further_information);
                    formData.append('meta_descriptions', meta_descriptions);

                    var filterable_checkbox = [];
                    $("#editProductForm .attributes_filterable").each(function() {
                        if ($(this).prop("checked") == true) {
                            filterable_checkbox.push(1);
                        } else {
                            filterable_checkbox.push(2);
                        }

                    });
                    formData.append('filterable_checkbox', filterable_checkbox);

                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#editProductForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            })
                            $('#dataTable').DataTable().destroy();
                            getproduct();
                            $('#editModal').modal('hide');
                            $('#editProductBtn').prop('disabled', false);
                            location.reload();
                        },
                        error: function(xhr) {
                            $('#editProductBtn').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#editProductForm .server_side_error').empty();
                            $('#editProductForm .server_side_error').html(
                                '<div class="alert alert-danger" role="alert">' + errorMessage +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                            );
                        },
                    })
                }
            })

            // ===== One-click visibility toggle (no form submit) =====
            $(document).on('change', '.visibility-toggle', function() {
                let toggle = $(this);
                let id = toggle.attr('data-id');
                let newStatus = toggle.is(':checked') ? 1 : 0;

                $.ajax({
                    url: "{{ url('admin/product/status') }}/" + id + "/" + newStatus,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        if (data.type == 'success') {
                            // Update the status badge in the same row instantly
                            let badge = (data.status == 1)
                                ? '<span class="badge bg-primary w-80">Active</span>'
                                : '<span class="badge bg-danger w-80">Inactive</span>';
                            toggle.closest('tr').find('td:nth-child(9)').html(badge);

                            $.toast({
                                heading: data.status == 1 ? 'Visible' : 'Hidden',
                                text: data.message,
                                position: 'top-center',
                                icon: data.status == 1 ? 'success' : 'warning'
                            });
                        } else {
                            // revert on failure
                            toggle.prop('checked', !newStatus);
                            $.toast({
                                heading: 'Error',
                                text: data.message || 'Could not update visibility.',
                                position: 'top-center',
                                icon: 'error'
                            });
                        }
                    },
                    error: function() {
                        toggle.prop('checked', !newStatus);
                        $.toast({
                            heading: 'Error',
                            text: 'Something went wrong. Please try again.',
                            position: 'top-center',
                            icon: 'error'
                        });
                    }
                });
            });

            $(document).on('click', '.edit_btn', function(e) {
                e.preventDefault();
                let id = $(this).attr('data-id');
                $.ajax({
                    url: "{{ url('/admin/product/edit/') }}/" + id,
                    type: "GET",
                    dataType: "html",
                    success: function(data) {
                        $('#editModal .modal-content').html(data);
                        $('#editModal').modal('show');
                        initSummerNote();
                        $('.edit_category_select2').select2({
                            dropdownParent: $('#editModal')
                        });

                        $('#editModal #meta_tag').select2({
                            dropdownParent: $('#editModal'),
                            tags: true,
                            tokenSeparators: [',', ' '],
                            width: "100%"
                        });

                    }
                })
            });

            $(document).on('click', '.delete_btn', function(e) {
                e.preventDefault();
                let id = $(this).attr('data-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ url('/admin/product/delete/') }}/" + id,
                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                if (data.success) {
                                    $.toast({
                                        heading: 'Success',
                                        text: data.success,
                                        position: 'top-center',
                                        icon: 'success'
                                    })
                                } else {
                                    $.toast({
                                        heading: 'Error',
                                        text: data.error,
                                        position: 'top-center',
                                        icon: 'error'
                                    })
                                }
                                $('#dataTable').DataTable().destroy();
                                getproduct();
                            }
                        })

                    }
                })
            })

            $(document).on('click', '#bulk_action_button', function(e) {
                e.preventDefault();
                let bulkOption = $('#bulk_option_form #bulkOption').val();
                if (bulkOption == '') {
                    $.toast({
                        heading: 'Error',
                        text: 'Please select bulk option.',
                        position: 'top-center',
                        icon: 'error'
                    })
                } else if ($('.checkbox_single_select:checked').length <= 0) {
                    $.toast({
                        heading: 'Error',
                        text: 'Please select at least one product.',
                        position: 'top-center',
                        icon: 'error'
                    })
                } else {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            let form = document.getElementById('bulk_option_form');
                            let formData = new FormData(form);
                            $.ajax({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                url: $('#bulk_option_form').attr('action'),
                                type: "POST",
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function(response) {
                                    $.toast({
                                        heading: 'Success',
                                        text: response.message,
                                        position: 'top-center',
                                        icon: 'success'
                                    })
                                    $('#dataTable').DataTable().destroy();
                                    getproduct();
                                    //location.reload();
                                },
                                error: function(xhr) {
                                    let errorMessage = '';
                                    $.each(xhr.responseJSON.errors, function(key, value) {
                                        errorMessage += ('' + value + '<br>');
                                    });
                                    $.toast({
                                        heading: 'Error',
                                        text: errorMessage,
                                        position: 'top-center',
                                        icon: 'error'
                                    })
                                },
                            })
                        }
                    })
                }
            });

            var create_attributes_row = 1;

            $(document).on('click', '#createModal #addAttributes', function(e) {
                e.preventDefault();
                create_attributes_row++;
                $('#createModal .attributes_area tbody').append(
                    '<tr class="attributes' + create_attributes_row + '" data-row="' + create_attributes_row +
                    '">' +
                    '<td><input type="checkbox" class="attributes_filterable" name="filterable[]" ></td>' +
                    '<td><input type="text" class="form-control" name="attributes_name[]" placeholder="Attributes name"></td>' +
                    '<td><input type="text" class="form-control" name="attributes_value[]" placeholder="Attributes value"></td>' +
                    '<td class="text-center"><a href="" type="button" class="btn btn-sm btn-danger remove_attributes"  id="attributes' +
                    create_attributes_row + '"><i class="fa fa-trash"></i></a></td>' +
                    '</tr>'
                );
            })

            $(document).on('click', '#createModal .remove_attributes', function(e) {
                e.preventDefault();
                let id = $(this).attr('id');
                let row = $(this).attr('data-row');
                // alert(id);
                $("#createModal .attributes_area tbody ." + id).remove();
                create_attributes_row = $('#createModal tbody tr:last').attr('data-row');
            })

            $(document).on('click', '#editModal #addAttributes', function(e) {
                e.preventDefault();
                create_attributes_row++;
                $('#editModal .attributes_area tbody').append(
                    '<tr class="attributes' + create_attributes_row + '" data-row="' + create_attributes_row +
                    '">' +
                    '<td><input type="checkbox" class="attributes_filterable" name="filterable[]" ></td>' +
                    '<td><input type="text" class="form-control" name="attributes_name[]" placeholder="Attributes name"></td>' +
                    '<td><input type="text" class="form-control" name="attributes_value[]" placeholder="Attributes value"></td>' +
                    '<td class="text-center"><a href="" type="button" class="btn btn-sm btn-danger remove_attributes"  id="attributes' +
                    create_attributes_row + '"><i class="fa fa-trash"></i></a></td>' +
                    '</tr>'
                );
            })

            $(document).on('click', '#editModal .remove_attributes', function(e) {
                e.preventDefault();
                let id = $(this).attr('id');
                let row = $(this).attr('data-row');
                // alert(id);
                $("#editModal .attributes_area tbody ." + id).remove();
                create_attributes_row = $('#editModal tbody tr:last').attr('data-row');
            })

            $(document).on('click', '#createModal .next_btn', function(e) {
                e.preventDefault();
                let step = $(this).attr('data-step-open');
                let step_btn = $(this).attr('data-step-button');

                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#createModal .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    let step = $(this).attr('data-step-open');
                    let step_btn = $(this).attr('data-step-button');

                    $('#createModal .step').removeClass('active show');
                    $('#createModal .step_btn').removeClass('d-block');
                    $('#createModal .step_btn').addClass('d-none');

                    $('#createModal .' + step).addClass('active show');
                    $('#createModal .' + step_btn).removeClass('d-none');
                    $('#createModal .' + step_btn).addClass('d-block');
                }
            })

            $(document).on('click', '#editModal .next_btn', function(e) {
                e.preventDefault();
                let step = $(this).attr('data-step-open');
                let step_btn = $(this).attr('data-step-button');

                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#editModal .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    let step = $(this).attr('data-step-open');
                    let step_btn = $(this).attr('data-step-button');

                    $('#editModal .step').removeClass('active show');
                    $('#editModal .step_btn').removeClass('d-block');
                    $('#editModal .step_btn').addClass('d-none');

                    $('#editModal .' + step).addClass('active show');
                    $('#editModal .' + step_btn).removeClass('d-none');
                    $('#editModal .' + step_btn).addClass('d-block');
                }
            })

            $(document).on('click', '.custom_option_btn', function(e) {
                e.preventDefault();
                let id = $(this).attr('data-id');
                getCustomOptionModel(id);
                $('.back_btn_area').hide();
                $('#customModal').modal('show');
                setTimeout(function() {
                    $('.select2').select2({
                        tags: true,
                        dropdownParent: $('#customModal')
                    });
                }, 500);
            });


            function getCustomOptionModel(id) {
                $.ajax({
                    url: "{{ url('/admin/product/custom-option/') }}/" + id,
                    type: "GET",
                    dataType: "html",
                    success: function(data) {
                        $('#customModal .modal-content').html(data);
                    }
                })
            }

            $(document).on('change', '.custom_field_id', function(e) {
                e.preventDefault();
                let id = $(this).val();
                if (id != '') {
                    $.ajax({
                        url: "{{ url('/admin/product/custom-option/sub-option/') }}/" + id,
                        type: "GET",
                        dataType: "html",
                        success: function(data) {
                            let empty = $('.custom_field_sub_option').empty();
                            $('.custom_field_sub_option').append(data);
                            $('.select2').select2({
                                tags: true,
                                dropdownParent: $('#customModal')
                            });
                        }
                    })
                }
            });

            $(document).on('click', '.generate_html_btn', function(e) {
                e.preventDefault();
                let custom_field_id = $('.custom_field_id').val();
                let sub_option = $('.custom_field_sub_option').val();
                let product_id = $(this).attr('data-product-id');
                generateHtmlFroCustomOption(custom_field_id, sub_option, product_id);
            });

            function generateHtmlFroCustomOption(custom_field_id, sub_option, product_id) {
                $.ajax({
                    url: "{{ url('/admin/product/custom-option-generate-html') }}",
                    type: "GET",
                    data: {
                        'custom_field_id': custom_field_id,
                        'sub_option': sub_option,
                        'product_id': product_id
                    },
                    dataType: "html",
                    success: function(html) {
                        $('#customProductForm .generated_html_form_area').empty();
                        $('#customProductForm .generated_html_form_area').append(html);
                    }
                })
            }

            function editCustomOption(custom_field_id, sub_option, product_id) {
                $('.select_custom_field_area').hide();
                $('.back_btn_area').show();
                $('.custom_field_id').val(custom_field_id).trigger('change');
                setTimeout(function() {
                    $('.custom_field_sub_option').val(sub_option).trigger('change');
                }, 1000);
                generateHtmlFroCustomOption(custom_field_id, sub_option, product_id);
            }

            function deleteCustomOption(custom_field_id, sub_option, product_id) {
                $.ajax({
                    url: "{{ url('/admin/product/custom-option-delete') }}",
                    type: "GET",
                    data: {
                        'custom_field_id': custom_field_id,
                        'sub_option': sub_option,
                        'product_id': product_id
                    },
                    dataType: "json",
                    success: function(response) {
                        $.toast({
                            heading: 'Success',
                            text: response.message,
                            position: 'top-center',
                            icon: 'success'
                        })
                        getCustomOptionModel(product_id);
                        // $('#customModal').modal('hide');
                    }
                })
            }

            $(document).on('click', '#updateCustomOptionBtn', function(e) {
                e.preventDefault();
                let form = document.getElementById('customProductForm');
                var formData = new FormData(form);
                $('#updateCustomOptionBtn').prop('disabled', true);
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: $('#customProductForm').attr('action'),
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log(response);
                        $.toast({
                            heading: 'Success',
                            text: response.message,
                            position: 'top-center',
                            icon: 'success'
                        })
                        $('#dataTable').DataTable().destroy();
                        getproduct();
                        // $('#customModal').modal('hide');
                        getCustomOptionModel(response.product_id);
                        // location.reload();
                    },
                    error: function(xhr) {
                        let errorMessage = '';
                        $.each(xhr.responseJSON.errors, function(key, value) {
                            errorMessage += ('' + value + '<br>');
                        });
                        $('#customProductForm .server_side_error').empty();
                        $('#customProductForm .server_side_error').html(
                            '<div class="alert alert-danger" role="alert">' + errorMessage +
                            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                        );
                        $('#updateCustomOptionBtn').prop('disabled', false);
                    },
                })
            })

            $(document).on('click', '#go_back_btn', function(e) {
                e.preventDefault();
                $('.generated_html_form_area').empty();
                $('.custom_field_id').val('').trigger('change');
                $('.custom_field_sub_option').empty();
                $('.custom_field_sub_option').append('<option value="">-- Select --</option>');
                $('.select_custom_field_area').show();
                $('.back_btn_area').hide();
            });

            function incrementRow(first_div, second_div, copy_single = null) {
                console.log(copy_single);
                if (copy_single == null) {
                    var maindiv = $('.' + first_div);
                } else {
                    var maindiv = $(copy_single).closest('.' + first_div);
                }
                var copydiv = maindiv.find('.' + second_div + ':last');
                var clonedDiv = copydiv.clone(true);
                var rowNumber = parseInt(copydiv.attr('data-row-no')) + 1;
                clonedDiv.attr('data-row-no', rowNumber);
                clonedDiv.insertAfter(copydiv);
            }

            function removeRow(event) {
                event.preventDefault();
                var row = event.target.closest('tr');
                row.remove();
            }

            function removeFile(element) {
                event.preventDefault();

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this file again!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: element.href,
                            type: "GET",
                            success: function(response) {
                                $.toast({
                                    heading: 'Success',
                                    text: response.message,
                                    position: 'top-center',
                                    icon: 'success'
                                })
                                if (response.type == 'success') {
                                    $(element).closest('div').remove();
                                }
                            },
                            error: function(xhr) {
                                let errorMessage = '';
                                $.each(xhr.responseJSON.errors, function(key, value) {
                                    errorMessage += ('' + value + '<br>');
                                });
                                $.toast({
                                    heading: 'Error',
                                    text: errorMessage,
                                    position: 'top-center',
                                    icon: 'error'
                                })
                            },
                        })
                    } else {

                    }
                })
            }
        </script>
    @endpush
@endsection

