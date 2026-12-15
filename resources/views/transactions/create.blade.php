@extends('layouts.master')

<style>
    #loader {display: none}
</style>

@section('content')
    <main class="content">

        <div class="mb-4">
            <h4 class="fw-bold mb-1">Create Transaction</h4>
            <p class="text-muted mb-0">
                Organize your income and expenses.
            </p>
        </div>

        <div class="row">
            <div class="col-lg-7">
                <div class="custom-card">

                    <div class="d-flex justify-content-end" >
                        <div class="spinner-border text-danger spinner-border-sm" id="loader" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>

                    <form action="{{ route('transactions.store') }}" method="POST">
                        @csrf

                        <!-- Category Type -->
                        <div class="mb-3">
                            <label class="form-label d-block">
                                Category Type <span class="text-danger">*</span>
                            </label>

                            <div class="d-flex gap-4">

                                <div class="form-check">
                                    <input type="radio" name="type" id="income" value="income"
                                        class="form-check-input">

                                    <label for="income" class="form-check-label">
                                        <i class="bi bi-arrow-down-left text-success me-1"></i>
                                        Income
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input type="radio" name="type" id="expense" value="expense"
                                        class="form-check-input">

                                    <label for="expense" class="form-check-label">
                                        <i class="bi bi-arrow-up-right text-danger me-1"></i>
                                        Expense
                                    </label>
                                </div>

                            </div>
                        </div>


                        <!-- Category Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Category Name <span class="text-danger">*</span>
                            </label>

                            <select name="category_id" id="category_select" class="form-select">

                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Amount <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="amount" class="form-control" />
                            @error('amount')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Amount <span class="text-danger">*</span>
                            </label>

                            <input type="date" name="occurred_on" class="form-control" />
                            @error('occurred_on')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>



                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Note <span class="text-danger">*</span>
                            </label>

                            <textarea name="note" class="form-control"></textarea>
                            @error('note')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2">

                            <a href="#" class="btn btn-light">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-plus-lg me-1"></i>
                                Create Transaction
                            </button>

                        </div>

                    </form>

                </div>
            </div>
        </div>

    </main>
@endsection

@push('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
        

            // target types radios
            $("input[name='type']").on("change", function() {
               $("#loader").show();

                let selectedType = $(this).val();
                let catSelect = $("#category_select");
                $("#category_select").html("<option>select category</option>")

                // sending ajax request
                $.ajax({
                    url: "{{ route('transactions.cattype') }}",
                    method: "GET",
                    dataType: "json", // return data type
                    data: {
                        selectedType: selectedType
                    },
                    success: function(data) {

                        // loop on categories   
                        data.forEach((cat) => {
                            console.log(cat)
                            $("<option>", {
                                value: cat.id,
                                text: cat.name
                            }).appendTo(catSelect)
                        });

                    },
                    error: function() {

                    },
                    complete: function() {
                        $("#loader").hide();
                    }
                });

            });



        });
    </script>
@endpush
