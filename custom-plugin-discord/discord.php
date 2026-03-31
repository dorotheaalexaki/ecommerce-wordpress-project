<?php
/*
Plugin Name: WooCommerce Discord Notifications
Description: Αποστολή ειδοποιήσεων στο Discord όταν ολοκληρώνεται μια παραγγελία στο WooCommerce.
Version: 1.0
Author: SportFever
*/

add_action('woocommerce_order_status_completed', 'send_order_notification_to_discord', 10, 1);

function send_order_notification_to_discord($order_id) {
    // Λάβετε τις λεπτομέρειες της παραγγελίας
    $order = wc_get_order($order_id);
    $order_data = $order->get_data();
    $order_total = $order_data['total'];
    $order_currency = $order_data['currency'];
    $order_date = $order_data['date_created']->date('Y-m-d H:i:s');
    $order_items = $order->get_items();
    $items_list = '';

    // Δημιουργία λίστας προϊόντων
    foreach ($order_items as $item) {
        $items_list .= $item->get_name() . ' (x' . $item->get_quantity() . "),\n";
    }
    $items_list = rtrim($items_list, ",\n");

    // Δημιουργία μηνύματος για το Discord
    $discord_message = [
        "username" => "WooCommerce Bot",
        "embeds" => [
            [
                "title" => "🎉 Νέα Παραγγελία Ολοκληρώθηκε!",
                "color" => 3066993, // Πράσινο χρώμα
                "fields" => [
                    [
                        "name" => "💵 Σύνολο",
                        "value" => "{$order_total} {$order_currency}",
                        "inline" => true
                    ],
                    [
                        "name" => "📅 Ημερομηνία",
                        "value" => $order_date,
                        "inline" => true
                    ],
                    [
                        "name" => "🛒 Προϊόντα",
                        "value" => $items_list
                    ]
                ]
            ]
        ]
    ];

    // Webhook URL
    $webhook_url = 'https://discord.com/api/webhooks/1330254993781162115/rMPPeM4iu6KduazgfjZmiIfRBaWaEe5BoagPqhEDQAZ4kVYm5gE714S7HnbJsVeD9BY5';

    // Αποστολή ειδοποίησης μέσω cURL
    $args = [
        'body' => json_encode($discord_message),
        'headers' => [
            'Content-Type' => 'application/json'
        ],
    ];

    wp_remote_post($webhook_url, $args);
}
