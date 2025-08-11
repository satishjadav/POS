    <html>

    <head>
        <title>POS</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="card mt-3">
                        <div class="card-head">
                            <h3>POS</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-6"></div>
                                <div class="col-6">
                                    <input type="text" placeholder="Search By Name and Barcode" class="form-control" onkeyup="searchByName(this.value)">
                                    <ul class="product-list-show"></ul>
                                </div>
                                <div class="col-md-12" style="height: 484px;">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <td>SNo.</td>
                                                <td>Name</td>
                                                <td>Price</td>
                                                <td>QTY</td>
                                                <td>Total Price</td>
                                                <td>Option</td>
                                            </tr>
                                        </thead>
                                        <tbody class="product-list-append">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <span class="text-bolder text-primary"> Total items: <span class="total-items">0</span></span>
                                </div>
                                <div class="col-md-12">
                                    <span class="text-bolder text-success"> Total Price: <span class="total-price-amount">00</span></span>
                                    <button class="float-end btn btn-primary">Pay now</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card mt-3">
                        <div class="card-head">
                            <h3>Product</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @if($product)
                                @foreach($product as $val)
                                <div class="col-md-4">
                                    <div>
                                        <img src="/asset/{{$val['image']}}" alt="">
                                    </div>
                                    <span>{{ $val['name']}}-{{$val['barcode']}}</span>
                                    <h3>Price :{{$val['price']}}</h3>
                                    <a class="btn btn-primary" onclick="productAdd(this,{{$val['id']}})" data-name="{{$val['name']}}" data-price="{{$val['price']}}">Add Product</a>
                                </div>
                                @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <script
            src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
        <script>
            const ArrayPush = [];

            function productAdd(that, id, option = true) {
                if (option == 2) {
                    $('.product-list-show').html('');
                }
                if (option) {
                    let product = ArrayPush.find(pos => pos.id === id)
                    if (product) {
                        product['qty'] = product['qty'] + 1;
                        product['total'] = product['qty'] * product['price'];
                    } else {
                        ArrayPush.push({
                            "id": id,
                            "name": $(that).data('name'),
                            "price": $(that).data('price'),
                            "qty": 1,
                            "total": $(that).data('price'),
                        });
                    }
                }
                let html = '';
                let priceT = 0;
                ArrayPush.forEach(async (data, index) => {

                    html += `<tr>
                                                <td>${index + 1}</td>
                                                <td>${data.name}</td>
                                                <td>${data.price}</td>
                                                <td>${data.qty}</td>
                                                <td>${data.total}</td>
                                                <td><a class="btn btn-danger" onclick="removeproduct(${data.id})">-</a></td>
                                            </tr>`;
                    priceT += data.total;
                });
                $('.product-list-append').html(html);
                $('.total-price-amount').text(priceT);
                $('.total-items').text(ArrayPush.length);
                // console.log(product);
                console.log(ArrayPush);
            }

            function removeproduct(id) {
                let product = ArrayPush.findIndex(pos => pos.id === id);
                if (product >= 0) {
                    ArrayPush.splice(product, 1);
                }
                productAdd('', '', false);
            }

            const allList = @json($product);

            function searchByName(val) {
                // const result = allList.filter((word) => word.name == val ||  word.barcode == val);
                const result = allList.filter((word) => word.name.toLowerCase().includes(val.toLowerCase()) || word.barcode.toLowerCase().includes(val));
                if (result && val.length > 1) {
                    let html = '';
                    result.forEach(async (data, index) => {
                        html += `<li onclick="productAdd(this,${data.id},2)" data-name="${data.name}" data-price="${data.price}">${data.name} - ${data.barcode}</li>`
                    });
                    $('.product-list-show').html(html);
                } else {
                    $('.product-list-show').html('');
                }
            }
        </script>
    </body>

    </html>