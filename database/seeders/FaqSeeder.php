<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'category' => 'Orders',
                'question' => 'How do I place an order?',
                'answer' => 'Open a product, choose the quantity, add it to your cart and continue to checkout. Enter your delivery details and submit the order. The confirmation page shows the order number and total recorded by the store.',
            ],
            [
                'category' => 'Orders',
                'question' => 'Can I change or cancel an order?',
                'answer' => 'Contact support as soon as possible with your order number. Orders can usually be changed while they are still Pending or Processing. Once dispatched, cancellation may no longer be possible; see the Cancellation Policy for details.',
            ],
            [
                'category' => 'Orders',
                'question' => 'How do I track my order?',
                'answer' => 'Sign in and open My Orders to see the current status and progress of each order. If tracking is available, it will appear on the order page. You can also contact support with your order number.',
            ],
            [
                'category' => 'Delivery',
                'question' => 'How much does delivery cost?',
                'answer' => 'Delivery is free on orders of ₹500 or more. Orders below ₹500 carry a flat delivery fee of ₹49. The cart and checkout show the charge before you submit the order.',
            ],
            [
                'category' => 'Delivery',
                'question' => 'How long does delivery take?',
                'answer' => 'Orders are usually processed within one to two business days. Delivery time after dispatch depends on your address and the courier network. Weekends and public holidays may add a day.',
            ],
            [
                'category' => 'Returns',
                'question' => 'How do I return an item?',
                'answer' => 'Open My Orders and contact support with the order number and the item you want to return. Our team will confirm eligibility and provide return instructions. Do not send an item back before receiving those instructions.',
            ],
            [
                'category' => 'Returns',
                'question' => 'When will I receive my refund?',
                'answer' => 'Approved refunds are submitted promptly. The time taken to appear depends on your bank or payment provider. For cash on delivery orders, support will agree the refund method with you.',
            ],
            [
                'category' => 'Payments',
                'question' => 'Which payment methods are accepted?',
                'answer' => 'The store currently supports cash on delivery on eligible orders. The checkout page always shows the payment method available for your order before you submit it.',
            ],
            [
                'category' => 'Payments',
                'question' => 'Why is my order marked unpaid?',
                'answer' => 'Cash on delivery orders remain unpaid until the courier collects payment. Your account shows the current payment status, and the admin team updates it when payment is confirmed.',
            ],
            [
                'category' => 'Account',
                'question' => 'How do I reset my password?',
                'answer' => 'Use the Forgot password link on the sign-in page. Enter the email address on your account and follow the reset link. If the email does not arrive, check your spam folder before contacting support.',
            ],
            [
                'category' => 'Account',
                'question' => 'How do I update my address?',
                'answer' => 'Sign in, open Saved Addresses from your account menu and add or edit the address. You can mark one address as the default so it is selected first at checkout.',
            ],
            [
                'category' => 'Support',
                'question' => 'How do I contact a human?',
                'answer' => 'Use the Contact page or the support chat. Include your order number where relevant so the team can find the order quickly. Never send card numbers, passwords or one-time codes.',
            ],
        ];

        foreach ($faqs as $index => $faq) {
            Faq::query()->updateOrCreate(
                ['question' => $faq['question']],
                [
                    'category' => $faq['category'],
                    'answer' => $faq['answer'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }
}
