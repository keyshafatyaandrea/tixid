@extends('templates.app')

@section('content')
    <div class="container card my-5 p-4" style="margin-bottom: 10% !important">
        <div class="card-body">
            <b>{{ $schedule['cinema']['name'] }}</b>
            <br>
            {{-- mengambil tgl hari ini : Carbon::now() --}}
            <b>{{ \Carbon\Carbon::now()->format('d M, Y') }} || {{ $hour }}</b>

            <div class="d-flex justify-content-center mt-30">
                <div class="row w-50">
                    <div class="col-4 d-flex">
                        <div style="width: 20px; height: 20px; background: #112646;"></div>
                        <p>Kursi Kosong</p>
                    </div>
                    <div class="col-4 d-flex">
                        <div style="width: 20px; height: 20px; background: #eaeaea"></div>
                        <p>Kursi Terjual</p>
                    </div>
                    <div class="col-4 d-flex">
                        <div style="width: 20px; height: 20px; background: #3e85ef"></div>
                        <p>Kursi Dipilih</p>
                    </div>
                </div>
            </div>

            @php
                //membuat array isi A-H untuk baris, 1-18 untuk nomor kursi
                $row = range('A', 'H');
                $col = range(1, 18);
            @endphp
            {{-- looping untuk membuat baris A-H --}}
            @foreach ($row as $baris)
                <div class="d-flex justify-content-center my-1">
                    {{-- looping untuk membuat kursi di satu baris --}}
                    @foreach ($col as $kursi)
                        {{-- jika kursi no 7, tambahkan space kosong untuk jalan --}}
                        @if ($kursi == 7)
                            <div style="width: 35px"></div>
                        @endif

                        @php
                        $seat = $baris . "-" . $kursi;
                        @endphp
                        {{-- munculkan A-1 A-2 dst --}}
                        @if (in_array($seat, $seatsFormat))
                            <div style="background:#e4e4e4; border-radius: 10px; width: 45px; height: 45px; cursor:pointer" class="p-2 mx-1 text-black text-center">
                                <span style="font-size: 12px" >{{ $baris }}-{{ $kursi }}</span>
                            </div>
                        @else
                        <div style="background:#112646; border-radius: 10px; width: 45px; height: 45px; cursor:pointer" class="p-2 mx-1 text-white text-center " onclick="selectedSeat('{{ $schedule->price }}', '{{ $baris }}', '{{ $kursi }}', this)">
                            <span style="font-size: 12px" >{{ $baris }}-{{ $kursi }}</span>
                        </div>
                        @endif
                    @endforeach
                </div>

            @endforeach
        </div>
    </div>
    <div class="w-100 p-2 text-center bg-light fixed-bottom" id="wrapBtn">
        <b class="w-100 p-3">LAYAR BIOSKOP</b>
        <div class="row" style="border:1px solid #d1d1d1">
            <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
                <p>Total Harga</p>
                <h5 id="totalPrice">Rp. -</h5>
            </div>
            <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
                <p>Kursi Dipilih</p>
                <h5 id="selectedSeats">-</h5>
            </div>
        </div>
         {{-- menyimpan value yang diperlukan untuk akses ringkasan pemesanan --}}
            <input type="hidden" name="user_id" value="{{ Auth::user()->id }}" id="user_id">
            <input type="hidden" name="schedule_id" value="{{ $schedule->id }}" id="schedule_id">
            <input type="hidden" name="hour" value="{{  $hour }}" id="hour">

            <div style="color: black; font-weight: bold; cursor:not-allowed;" class="w-100 text-center" id="btnOrder">RINGKASAN PEMESANAN</div>
        <!-- <a href="javascript:void(0)" style="color: black; font-weight: bold; cursor: not-allowed" class="w-100 text-center" id="btnOrder">RINGKASAN
            PEMESANAN</a> -->
    </div>
@endsection

@push('script')
    <script>
        // array data kursi yang sudah dipilih
        let seats = [];
        let totalPriceData = null;

        function selectedSeat(price, row, col, el) {
            //membuat A-1 sesuai row dan col yg dipilih
            let seatItem = row + "-" + col;
            // cek apakah kursi ini udah ada di array seats
            let indexSeats = seats.indexOf(seatItem);
            //jika ada akan muncul indexnya jika gaada -1
            if (indexSeats == -1) {
                // kalau gaada simpen kursi yg dipilih ke array
                seats.push(seatItem);
                //kasi warna biu muda ke element yg dipilih
                el.style.background = "#3eB5ef";
            } else {
                // kalau ada di array artinya klik kali ini untuk membatalkan pilihan (klikan ke 2 pada kursi)
                seats.splice(indexSeats, 1); //hapus item dari array
                // kembalikan warna ke birutua
                el.style.background = "#112646";
            }
            //menghitung total harga esuai kursi yang dipilih

            let totalPrice = price * (seats.length); // seats.length : jumlah item array
            totalPriceData = totalPrice;
            let totalPriceEl = document.querySelector("#totalPrice");
            totalPriceEl.innerText = "Rp. " + totalPrice;
            // memunculkan daftar kusri yang dipilih
            let selectedSeatsEl = document.querySelector("#selectedSeats");
            // seats.join(", ") mengubah array jadi string, dipisahkan dengan tanda tertentu
            selectedSeatsEl.innerText = seats.join(", ");

            //jika seatsnya lebih dari/sama dengan 1 aktifkan order dan tambah fungsi onclick untuk proses data tiket
            let btnOrder = document.querySelector("#btnOrder")

            if (seats.length > 0) {
                btnOrder.style.background = '#112646';
                btnOrder.style.color = 'white';
                btnOrder.style.cursor = 'pointer';
                btnOrder.onclick = createTicketData;
            } else {
                btnOrder.style.background = '';
                btnOrder.style.color = '';
                btnOrder.style.cursor = '';
                btnOrder.onclick = null;
            }
        }

        function createTicketData() {
            //ajax : ascynronous javascript and xml, jika mau akses data ke server melalui JS gunakan method  ajax({}). bisa digunakan hanya melalui jquery ($)
            $.ajax({
                url: "{{ route('tickets.store') }}", //routing untuk akses data
                method: "POST", //http method
                data: { // data yang akan dikirim (diambil pake Request $request)
                    _token: "{{ csrf_token() }}", // csrf token
                    user_id: $("#user_id").val(),
                    schedule_id: $("#schedule_id").val(),
                    rows_of_seats: seats,
                    quantity: seats.length,
                    total_price: totalPriceData,
                    hour : $('#hour').val()
                },
                success: function (response) {
                    // console.log(response)
                    //jika berhasilmenambahkan data, arahkan halaman ke ticket order(ringkasan order)
                    //response : message & data
                    let ticketId = response.data.id;
                    window.location.href = `/tickets/${ticketId}/order`;
                },
                error: function (message) {
                    console.log(message);
                    alert("Terjadi kesalahan ketika data tiket");
                }
            })
        }
    </script>
@endpush