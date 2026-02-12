<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OrderModel;
use App\Models\User;
use Mpdf\Mpdf;

class SendOrderMail extends Command
{
    protected $signature = 'order:mail 
        {order_id : The order ID} 
        {subject : Email subject} 
        {status : New order status code}';

    protected $description = 'Update order status, send invoice PDF with custom subject';

    public function handle()
    {
        $orderId = $this->argument('order_id');
        $subject = $this->argument('subject');
        $statusCode = $this->argument('status');

        $order = OrderModel::where('order_id', $orderId)->first();

        if (!$order) {
            $this->error("Order with ID {$orderId} not found.");
            return 1;
        }

        // Get user
        $user = $order->user ?? User::find($order->user_id);

        if (!$user) {
            $this->error("User for order {$orderId} not found.");
            return 1;
        }

        // Render email body (a lightweight view you control)
        $mailbody = view('mail.order_invoice', compact('order'))->render();

        // Render invoice PDF view
        $pdfHtml = view('mail.order_invoice', compact('order'))->render();
        $mpdf = new Mpdf();
        $mpdf->WriteHTML($pdfHtml);
        $pdfContent = $mpdf->Output('', 'S');

        // Send email with subject passed from command
        $ret = send_email($user->email, $subject, $mailbody, $pdfContent);
        printr($ret);
        $this->info("Order #{$order->order_number} updated and email sent with subject: {$subject}");

        return 0;
    }
}
