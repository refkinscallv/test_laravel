{{-- modal --}}
<dialog id="store_product" class="modal">
    <div class="modal-box">
        <h3 class="text-lg font-bold">New Product</h3>
        <div class="py-4">
            <form action="{{ url('store') }}" method="POST">
                @csrf
                <div class="mb-5">
                    <label for="name" class="text-xs font-bold mb-2 block">Name</label>
                    <input type="text" class="input w-full" name="name">
                </div>
                <div class="mb-5">
                    <label for="description" class="text-xs font-bold mb-2 block">Description</label>
                    <textarea type="text" class="textarea w-full" name="description"></textarea>
                </div>
                <div class="mb-5">
                    <label for="price" class="text-xs font-bold mb-2 block">Price</label>
                    <input type="text" class="input w-full" name="price" oninput="this.value = this.value.replace(/[^0-9.,]/g, '')">
                </div>
                <div class="mb-5">
                    <label for="qty" class="text-xs font-bold mb-2 block">QTY</label>
                    <input type="text" class="input w-full" name="qty" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                </div>
                <div class="flex items-center justify-between">
                    <button type="submit" class="btn btn-primary">Add</button>
                    <button type="button" class="btn btn-error" onclick="store_product.close()">Close</button>
                </div>
            </form>
        </div>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>

<dialog id="update_product" class="modal">
    <div class="modal-box">
        <h3 class="text-lg font-bold">Update Product</h3>
        <div class="py-4">
            <form action="{{ url('update') }}" method="POST" id="frm_update_product">
                @csrf
                @method('PUT')
                <div class="mb-5">
                    <label for="name" class="text-xs font-bold mb-2 block">Name</label>
                    <input type="text" class="input w-full" name="name" id="name">
                </div>
                <div class="mb-5">
                    <label for="description" class="text-xs font-bold mb-2 block">Description</label>
                    <textarea type="text" class="textarea w-full" name="description" id="description"></textarea>
                </div>
                <div class="mb-5">
                    <label for="price" class="text-xs font-bold mb-2 block">Price</label>
                    <input type="text" class="input w-full" name="price" id="price" oninput="this.value = this.value.replace(/[^0-9.,]/g, '')">
                </div>
                <div class="mb-5">
                    <label for="qty" class="text-xs font-bold mb-2 block">QTY</label>
                    <input type="text" class="input w-full" name="qty" id="qty" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                </div>
                <div class="flex items-center justify-between">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-error" onclick="update_product.close()">Close</button>
                </div>
            </form>
        </div>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>

<div class="my-5 w-full lg:w-[70%] m-auto">
    {{-- title --}}
    <h1 class="font-bold text-4xl text-center">CRUD Laravel</h1>

    {{-- action button --}}
    <div class="my-5 flex items-center gap-5">
        <button type="button" class="btn btn-primary" onclick="store_product.showModal()"><i class="ri-add-line me-1"></i> Product</button>
        <form action="{{ url('store') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary"><i class="ri-add-line me-1"></i>  Product (Random)</button>
        </form>
    </div>

    {{-- alert --}}
    @if(session('alert'))
        <div id="flash-alert" role="alert" class="alert {{ (session('alert')['status'] ? 'alert-success' : 'alert-error') }} relative flex items-center justify-between transition-all duration-500 ease-in-out my-5">
            <span>{{ session('alert')['message'] ?? 'Unknown message' }}</span>
            <button type="button" class="btn btn-sm btn-ghost btn-circle" onclick="closeAlert()"><i class="ri-close-line"></i></button>
        </div>
    @endif

    {{-- table --}}
    <div class="overflow-x-auto">
        <table class="table" id="products_table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>QTY</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($product['data'] as $key => $val)
                    <tr>
                        <td>{{ $val['name'] }}</td>
                        <td>{{ $val['description'] }}</td>
                        <td>${{ number_format($val['price'], 2, '.', ',') }}</td>
                        <td>{{ number_format($val['qty'], 0, ',', '.') }}</td>
                        <td>{{ \Carbon\Carbon::parse($val['created_at'])->format('Y-m-d H:i:s') }}</td>
                        <td>{{ \Carbon\Carbon::parse($val['updated_at'])->format('Y-m-d H:i:s') }}</td>
                        <td class="flex items-center gap-3">
                            <button class="btn btn-success btn-sm btn-circle" type="button" onclick="updateProduct({{ $val['id'] }})"><i class="ri-edit-line text-white"></i></button>
                            <form action="{{ url('delete/'. $val['id']) }}" method="POST" onsubmit="return confirm('Are you sure, want to delete this item?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-error btn-sm btn-circle"><i class="ri-delete-bin-line"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    const url = (path = '') => { `{{ url('') }}/${path}` }

    $(document).ready(() => {
        $('#products_table').DataTable({
            ordering: false
        })

        $('#flash-alert button').on('click', function() {
            $('#flash-alert').remove();
        });

        setTimeout(() => {
            $('#flash-alert').remove();
        }, 5000);
    })

    function updateProduct(id) {
        const modal = $('#update_product')
        const form = $('#frm_update_product')

        axios.get(`/get/${id}`)
            .then(res => {
                const data = res.data.data

                modal[0].showModal()

                form.prop('action', `/update/${data.id}`)
                form.find('#name').val(data.name)
                form.find('#description').val(data.description)
                form.find('#price').val(data.price)
                form.find('#qty').val(data.qty)
            })
            .catch(err => {
                alert(err)
                modal[0].close()
            })
    }
</script>
