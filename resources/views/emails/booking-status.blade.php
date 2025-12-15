<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Status Update</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #1a1a2e;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #1a1a2e; padding: 40px 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background: linear-gradient(135deg, #222831 0%, #1f1f2e 100%); border-radius: 20px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #ffbe33, #ff9500); padding: 30px; text-align: center;">
                            <h1 style="margin: 0; color: #222; font-size: 28px; font-weight: 700;">Feane Restaurant</h1>
                            <p style="margin: 5px 0 0; color: #333; font-size: 14px;">Fine Dining Experience</p>
                        </td>
                    </tr>
                    
                    <!-- Status Icon -->
                    <tr>
                        <td style="padding: 40px 40px 20px; text-align: center;">
                            @if($booking->status === 'confirmed')
                                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #28a745, #20c997); border-radius: 50%; margin: 0 auto 20px; display: inline-flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 40px;">✅</span>
                                </div>
                                <h2 style="color: #fff; margin: 0 0 10px; font-size: 24px;">Booking Confirmed!</h2>
                                <p style="color: #888; margin: 0;">Your table has been reserved successfully</p>
                            @elseif($booking->status === 'cancelled')
                                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #dc3545, #c82333); border-radius: 50%; margin: 0 auto 20px; display: inline-flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 40px;">❌</span>
                                </div>
                                <h2 style="color: #fff; margin: 0 0 10px; font-size: 24px;">Booking Cancelled</h2>
                                <p style="color: #888; margin: 0;">Your table booking has been cancelled</p>
                            @else
                                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #ffc107, #ffbe33); border-radius: 50%; margin: 0 auto 20px; display: inline-flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 40px;">📋</span>
                                </div>
                                <h2 style="color: #fff; margin: 0 0 10px; font-size: 24px;">Booking Status Updated</h2>
                                <p style="color: #888; margin: 0;">Your booking status has been updated</p>
                            @endif
                        </td>
                    </tr>
                    
                    <!-- Booking Details -->
                    <tr>
                        <td style="padding: 0 40px 30px;">
                            <div style="background: rgba(255,255,255,0.03); border-radius: 15px; padding: 25px; border: 1px solid rgba(255,255,255,0.1);">
                                <h3 style="color: #ffbe33; margin: 0 0 20px; font-size: 16px;">Reservation Details</h3>
                                
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td style="color: #888; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">Booking ID</td>
                                        <td style="color: #ffbe33; padding: 8px 0; text-align: right; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.05);">#{{ $booking->id }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color: #888; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">Status</td>
                                        <td style="padding: 8px 0; text-align: right; border-bottom: 1px solid rgba(255,255,255,0.05);">
                                            <span style="background: {{ $booking->status === 'cancelled' ? '#dc354520' : ($booking->status === 'confirmed' ? '#28a74520' : '#ffc10720') }}; color: {{ $booking->status === 'cancelled' ? '#dc3545' : ($booking->status === 'confirmed' ? '#28a745' : '#ffc107') }}; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">{{ ucfirst($booking->status) }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="color: #888; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">Guest Name</td>
                                        <td style="color: #fff; padding: 8px 0; text-align: right; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.05);">{{ $booking->name }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color: #888; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">Date</td>
                                        <td style="color: #fff; padding: 8px 0; text-align: right; border-bottom: 1px solid rgba(255,255,255,0.05);">{{ $booking->booking_date->format('l, F d, Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color: #888; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">Time</td>
                                        <td style="color: #fff; padding: 8px 0; text-align: right; border-bottom: 1px solid rgba(255,255,255,0.05);">{{ $booking->booking_time ? \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') : 'Not specified' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color: #888; padding: 8px 0;">Number of Guests</td>
                                        <td style="color: #ffbe33; padding: 8px 0; text-align: right; font-weight: 600;">{{ $booking->persons }} persons</td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                    </tr>
                    
                    @if($booking->status === 'confirmed')
                    <!-- Important Note -->
                    <tr>
                        <td style="padding: 0 40px 30px;">
                            <div style="background: rgba(40,167,69,0.1); border-radius: 15px; padding: 20px; border: 1px solid rgba(40,167,69,0.3);">
                                <h4 style="color: #28a745; margin: 0 0 10px; font-size: 14px;">📌 Important Information</h4>
                                <ul style="color: #aaa; margin: 0; padding-left: 20px; font-size: 13px; line-height: 1.8;">
                                    <li>Please arrive 10 minutes before your reservation time</li>
                                    <li>Your table will be held for 15 minutes after the booking time</li>
                                    <li>For any changes, please contact us at least 2 hours in advance</li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @endif
                    
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 30px 40px; background: rgba(0,0,0,0.2); text-align: center;">
                            <p style="color: #888; margin: 0 0 10px; font-size: 13px;">Questions? Contact us at support@feane.com</p>
                            <p style="color: #666; margin: 0; font-size: 12px;">© {{ date('Y') }} Feane Restaurant. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
