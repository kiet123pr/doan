<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMIÈRE - Xác nhận đơn hàng</title>
</head>
<body style="margin:0; padding:0; background-color:#fbf9f9; font-family:'Hanken Grotesk',Arial,Helvetica,sans-serif; color:#000000;">

@php
    $money = function ($n) {
        return number_format((float) $n, 0, ',', '.');
    };
    $countProduct = count($items);
    $countUnit = 0;
    foreach ($items as $it) {
        $countUnit += (int) $it['qty'];
    }
    $shopUrl = env('FRONTEND_URL', 'http://localhost:3000');
@endphp

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#fbf9f9;">
    <tr>
        <td align="center" style="padding:40px 16px;">

            <!-- THƯƠNG HIỆU -->
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px;">
                <tr>
                    <td align="center" style="padding:0 0 28px;">
                        <span style="font-family:'Playfair Display',Georgia,'Times New Roman',serif; font-size:34px; font-weight:700; letter-spacing:-0.02em; color:#000000;">LUMIÈRE</span>
                    </td>
                </tr>
            </table>

            <!-- THẺ CHÍNH -->
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"
                   style="width:100%; max-width:600px; background-color:#ffffff; border:1px solid #cfc4c5; border-top:3px solid #000000;">
                <tr>
                    <td style="padding:40px 36px 36px;">

                        <!-- Nhãn -->
                        <p style="margin:0 0 20px; font-size:10px; font-weight:600; letter-spacing:0.2em; color:#735c00;">
                            XÁC NHẬN ĐƠN HÀNG
                        </p>

                        <!-- Tiêu đề -->
                        <h1 style="margin:0 0 16px; font-family:'Playfair Display',Georgia,'Times New Roman',serif; font-size:34px; line-height:1.2; font-weight:600; letter-spacing:-0.02em; color:#000000;">
                            Cảm ơn <span style="color:#735c00;">{{ $user->name }}</span><br>đã đặt hàng!
                        </h1>
                        <p style="margin:0 0 30px; font-size:14px; line-height:1.7; color:#4c4546;">
                            Cảm ơn bạn đã tin tưởng và lựa chọn.<br>
                            Dưới đây là thông tin đơn hàng của bạn.
                        </p>

                        <!-- Đường kẻ -->
                        <div style="border-top:1px solid #cfc4c5; margin-bottom:26px;"></div>

                        <!-- Tiêu đề chi tiết -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:16px;">
                            <tr>
                                <td align="left" style="font-family:'Playfair Display',Georgia,'Times New Roman',serif; font-size:20px; font-weight:600; color:#000000;">Chi tiết đơn hàng</td>
                                <td align="right" style="font-size:12px; color:#4c4546;">{{ $countProduct }} sản phẩm &middot; {{ $countUnit }} đơn vị</td>
                            </tr>
                        </table>

                        <!-- Bảng sản phẩm -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;">
                            <tr>
                                <td style="padding:0 0 12px; font-size:10px; font-weight:600; letter-spacing:0.14em; color:#4c4546;">SẢN PHẨM</td>
                                <td align="right" style="padding:0 8px 12px; font-size:10px; font-weight:600; letter-spacing:0.14em; color:#4c4546;">ĐƠN GIÁ</td>
                                <td align="center" style="padding:0 8px 12px; font-size:10px; font-weight:600; letter-spacing:0.14em; color:#4c4546;">SL</td>
                                <td align="right" style="padding:0 0 12px; font-size:10px; font-weight:600; letter-spacing:0.14em; color:#4c4546;">THÀNH TIỀN</td>
                            </tr>
                            @foreach ($items as $item)
                            <tr>
                                <td style="padding:20px 0; font-family:'Playfair Display',Georgia,'Times New Roman',serif; font-size:17px; font-weight:600; color:#000000; border-top:1px solid #cfc4c5;">{{ $item['name'] }}</td>
                                <td align="right" style="padding:20px 8px; font-size:15px; color:#4c4546; border-top:1px solid #cfc4c5;">{{ $money($item['price']) }}</td>
                                <td align="center" style="padding:20px 8px; font-size:15px; color:#4c4546; border-top:1px solid #cfc4c5;">{{ $item['qty'] }}</td>
                                <td align="right" style="padding:20px 0; font-size:15px; font-weight:700; color:#000000; border-top:1px solid #cfc4c5;">{{ $money($item['total']) }}</td>
                            </tr>
                            @endforeach
                        </table>

                        <!-- Tổng cộng -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                               style="margin-top:8px; background-color:#fbf9f9; border:1px solid #cfc4c5;">
                            <tr>
                                <td style="padding:22px 22px;" align="left" valign="middle">
                                    <p style="margin:0; font-size:10px; font-weight:600; letter-spacing:0.16em; color:#4c4546;">TỔNG CỘNG</p>
                                    <p style="margin:8px 0 0; font-size:12px; color:#4c4546;">
                                        @if ($countProduct == 1)
                                            {{ $items[0]['qty'] }} &times; {{ $money($items[0]['price']) }}
                                        @else
                                            {{ $countProduct }} sản phẩm &middot; {{ $countUnit }} đơn vị
                                        @endif
                                    </p>
                                </td>
                                <td style="padding:22px 22px;" align="right" valign="middle">
                                    <span style="font-family:'Playfair Display',Georgia,'Times New Roman',serif; font-size:30px; font-weight:600; color:#000000;">{{ $money($total) }}</span>
                                </td>
                            </tr>
                        </table>

                        <!-- Nút -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:28px;">
                            <tr>
                                <td align="center" style="background-color:#000000;">
                                    <a href="{{ $shopUrl }}" target="_blank"
                                       style="display:block; padding:19px 20px; font-size:11px; font-weight:600; letter-spacing:0.16em; color:#ffffff; text-decoration:none;">
                                        TIẾP TỤC MUA SẮM &rarr;
                                    </a>
                                </td>
                            </tr>
                        </table>

                        <!-- Đường kẻ -->
                        <div style="border-top:1px solid #cfc4c5; margin:30px 0 22px;"></div>

                        <!-- Hỗ trợ -->
                        <p style="margin:0; font-size:13px; font-weight:600; color:#000000;">Bạn cần hỗ trợ?</p>
                        <p style="margin:6px 0 0; font-size:12px; line-height:1.6; color:#4c4546;">Phản hồi email này để được giải đáp.</p>

                    </td>
                </tr>
            </table>

            <!-- Chân trang -->
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:600px;">
                <tr>
                    <td align="center" style="padding:26px 0 0; font-size:12px; line-height:1.7; color:#4c4546;">
                        Email xác nhận đơn hàng dành cho {{ $user->name }}.<br>
                        Vui lòng lưu lại để tiện đối chiếu khi cần.
                    </td>
                </tr>
            </table>

        </td>
    </tr>
</table>

</body>
</html>
