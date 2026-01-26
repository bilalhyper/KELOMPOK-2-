@extends('layouts.admin')

@section('title', 'Halaman Pemesanan')
@section('page_title', 'Halaman Pemesanan')

@section('styles')
<style>
    .order-status-container {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
    }

    .order-status-btn {
        width: 80px;
        padding: 0.4rem 0;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
    }

    /* Active States */
    .order-status-btn.active-lunas {
        background-color: #28a745; /* Green */
        color: white;
        box-shadow: 0 2px 8px rgba(40, 167, 69, 0.2);
    }

    .order-status-btn.active-belum {
        background-color: #dc3545; /* Red */
        color: white;
        box-shadow: 0 2px 8px rgba(220, 53, 69, 0.2);
    }

    /* Inactive States */
    .order-status-btn.inactive {
        background-color: transparent;
        color: #666;
    }

    .order-status-btn.inactive:hover {
        background-color: rgba(0,0,0,0.05);
    }
</style>
@endsection

@section('admin_content')
    <div class="admin-table-card">
        <table>
            <thead>
                <tr>
                    <th style="width: 20%;">Nama</th>
                    <th style="width: 20%;">Jenis</th>
                    <th style="width: 20%;">Tanggal</th>
                    <th style="width: 20%;">Total</th>
                    <th style="width: 20%;">Status</th>
                </tr>
            </thead>
            <tbody id="order-table-body">
                <tr>
                    <td>Adit</td>
                    <td>Trail</td>
                    <td>03/01/26</td>
                    <td>Rp250.000</td>
                    <td>
                        <div class="order-status-container">
                            <button class="order-status-btn active-lunas" onclick="toggleOrderStatus(this, 'lunas')">Lunas</button>
                            <button class="order-status-btn inactive" onclick="toggleOrderStatus(this, 'belum')">Belum</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>Adit</td>
                    <td>Trail</td>
                    <td>03/01/26</td>
                    <td>Rp250.000</td>
                    <td>
                        <div class="order-status-container">
                            <button class="order-status-btn active-lunas" onclick="toggleOrderStatus(this, 'lunas')">Lunas</button>
                            <button class="order-status-btn inactive" onclick="toggleOrderStatus(this, 'belum')">Belum</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>Adit</td>
                    <td>Trail</td>
                    <td>03/01/26</td>
                    <td>Rp250.000</td>
                    <td>
                        <div class="order-status-container">
                            <button class="order-status-btn active-lunas" onclick="toggleOrderStatus(this, 'lunas')">Lunas</button>
                            <button class="order-status-btn inactive" onclick="toggleOrderStatus(this, 'belum')">Belum</button>
                        </div>
                    </td>
                </tr>
                {{-- Empty placeholder rows --}}
                @for ($i = 0; $i < 6; $i++)
                <tr>
                    <td style="height: 45px;">&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>
@endsection

@section('scripts')
<script>
    function toggleOrderStatus(btn, type) {
        const container = btn.parentElement;
        const buttons = container.querySelectorAll('.order-status-btn');
        
        buttons.forEach(b => {
            b.classList.remove('active-lunas', 'active-belum');
            b.classList.add('inactive');
        });
        
        btn.classList.remove('inactive');
        if (type === 'lunas') {
            btn.classList.add('active-lunas');
        } else {
            btn.classList.add('active-belum');
        }
    }
</script>
@endsection
