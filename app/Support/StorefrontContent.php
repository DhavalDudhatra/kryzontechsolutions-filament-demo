<?php

namespace App\Support;

class StorefrontContent
{
    /**
     * @return array{title: string, description: string, updated_at: string, sections: array<int, array{heading: string, paragraphs: array<int, string>}>}
     */
    public static function privacyPolicy(): array
    {
        return [
            'title' => 'Privacy Policy',
            'description' => 'How KryzonMart collects, uses and protects your personal information.',
            'updated_at' => 'November 2026',
            'sections' => [
                [
                    'heading' => 'Information we collect',
                    'paragraphs' => [
                        'We collect the details you provide when you create an account, place an order or contact support. This includes your name, email address, phone number, delivery address and order history.',
                        'We also record basic technical information such as your browser type, device and pages visited so we can keep the store secure and improve the shopping experience.',
                    ],
                ],
                [
                    'heading' => 'How we use your information',
                    'paragraphs' => [
                        'Your information is used to process orders, arrange delivery, provide customer support, prevent fraud and meet our legal obligations.',
                        'With your consent, we may send order updates and occasional service messages. You can opt out of marketing messages at any time.',
                    ],
                ],
                [
                    'heading' => 'Sharing and disclosure',
                    'paragraphs' => [
                        'We share only the information needed to fulfil your order with delivery partners, payment providers and service providers acting on our behalf.',
                        'We do not sell your personal information. We may disclose information where required by law or to protect the rights and safety of our customers and the store.',
                    ],
                ],
                [
                    'heading' => 'Data retention and security',
                    'paragraphs' => [
                        'Order and account records are retained for as long as needed to provide the service and satisfy legal, tax and accounting requirements.',
                        'We use access controls, encryption in transit and regular reviews to protect your information. No online service can guarantee absolute security.',
                    ],
                ],
                [
                    'heading' => 'Your choices',
                    'paragraphs' => [
                        'You can review and update your profile and addresses from your account. You may request access, correction or deletion of your personal information by contacting support.',
                        'Some records must be retained for legal or accounting reasons even after an account is closed.',
                    ],
                ],
                [
                    'heading' => 'Contact us',
                    'paragraphs' => [
                        'For privacy questions or requests, contact our support team through the Contact page. We aim to respond within five business days.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array{title: string, description: string, updated_at: string, sections: array<int, array{heading: string, paragraphs: array<int, string>}>}
     */
    public static function terms(): array
    {
        return [
            'title' => 'Terms and Conditions',
            'description' => 'The rules that apply when you browse or shop on KryzonMart.',
            'updated_at' => 'November 2026',
            'sections' => [
                [
                    'heading' => 'Using the store',
                    'paragraphs' => [
                        'By accessing KryzonMart you agree to use the store lawfully and not to interfere with its operation, security or other customers.',
                        'You are responsible for keeping your account credentials private and for activity carried out through your account.',
                    ],
                ],
                [
                    'heading' => 'Products and availability',
                    'paragraphs' => [
                        'Product descriptions, images and prices are presented as accurately as possible. Minor differences in colour or packaging may occur.',
                        'Stock is limited and availability can change before checkout is completed. We may cancel an order if an item becomes unavailable and will refund any amount already paid.',
                    ],
                ],
                [
                    'heading' => 'Orders and payment',
                    'paragraphs' => [
                        'An order is confirmed only after it is accepted and recorded by the store. Prices and totals are recalculated on the server at the time of ordering.',
                        'Cash on delivery is available where offered. Any online payment option will show the applicable provider terms before payment.',
                    ],
                ],
                [
                    'heading' => 'Delivery and returns',
                    'paragraphs' => [
                        'Delivery estimates are indicative and depend on the destination and courier network. Please review the Shipping Policy for details.',
                        'Returns are governed by the Return Policy. Items must be unused and returned with their original packaging unless they arrived damaged or incorrect.',
                    ],
                ],
                [
                    'heading' => 'Limitation of liability',
                    'paragraphs' => [
                        'To the extent permitted by law, KryzonMart is not liable for indirect or consequential loss arising from the use of the store.',
                        'Nothing in these terms limits rights that cannot be excluded under applicable consumer law.',
                    ],
                ],
                [
                    'heading' => 'Changes to these terms',
                    'paragraphs' => [
                        'We may update these terms as the store evolves. The current version is always published on this page, and continued use of the store means you accept it.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array{title: string, description: string, updated_at: string, sections: array<int, array{heading: string, paragraphs: array<int, string>}>}
     */
    public static function returnPolicy(): array
    {
        return [
            'title' => 'Return Policy',
            'description' => 'How to return an item and when a refund or replacement applies.',
            'updated_at' => 'November 2026',
            'sections' => [
                [
                    'heading' => 'Return window',
                    'paragraphs' => [
                        'Most unused items can be returned within seven days of delivery. The item should be in its original condition with tags, accessories and packaging.',
                        'Some products, such as personal care items and opened software, cannot be returned for hygiene or licensing reasons. Any exclusions are shown on the product page.',
                    ],
                ],
                [
                    'heading' => 'Damaged or incorrect items',
                    'paragraphs' => [
                        'If your order arrives damaged, incomplete or different from what you ordered, contact us within 48 hours of delivery with your order number and photos where possible.',
                        'We will arrange a replacement or refund once the issue is verified. Please keep the packaging until the case is resolved.',
                    ],
                ],
                [
                    'heading' => 'How to start a return',
                    'paragraphs' => [
                        'Open your order from My Orders and contact support with the order number and the item you want to return. Our team will confirm eligibility and provide return instructions.',
                        'Do not send an item back before receiving return instructions, as unapproved returns may not be accepted.',
                    ],
                ],
                [
                    'heading' => 'Refunds',
                    'paragraphs' => [
                        'Approved refunds are issued to the original payment method, or as agreed for cash on delivery orders. Processing times depend on your bank or payment provider.',
                        'Delivery charges are refunded only when the return is due to a damaged, incorrect or defective item.',
                    ],
                ],
                [
                    'heading' => 'Non-returnable situations',
                    'paragraphs' => [
                        'Returns may be declined where an item shows signs of use, is missing parts, or is returned outside the allowed window without an approved reason.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array{title: string, description: string, updated_at: string, sections: array<int, array{heading: string, paragraphs: array<int, string>}>}
     */
    public static function shippingPolicy(): array
    {
        return [
            'title' => 'Shipping Policy',
            'description' => 'Delivery areas, charges and timelines for KryzonMart orders.',
            'updated_at' => 'November 2026',
            'sections' => [
                [
                    'heading' => 'Delivery areas',
                    'paragraphs' => [
                        'We deliver to serviceable addresses within the regions shown at checkout. Enter a complete address with a valid postal code to confirm serviceability.',
                    ],
                ],
                [
                    'heading' => 'Charges',
                    'paragraphs' => [
                        'Delivery is free on orders of ₹500 or more. Orders below that amount carry a flat delivery fee of ₹49, which is shown in the cart and at checkout before you place the order.',
                    ],
                ],
                [
                    'heading' => 'Processing and delivery time',
                    'paragraphs' => [
                        'Orders are usually processed within one to two business days. Delivery time after dispatch depends on the destination and courier network.',
                        'Orders placed on weekends or public holidays may be processed on the next business day.',
                    ],
                ],
                [
                    'heading' => 'Tracking',
                    'paragraphs' => [
                        'When tracking is available, updates are shown in your account under My Orders. You can also contact support with your order number for a status update.',
                    ],
                ],
                [
                    'heading' => 'Failed delivery',
                    'paragraphs' => [
                        'Please provide a reachable phone number and an address where someone can receive the parcel. If delivery fails because the address is incomplete or unavailable, the courier may attempt again or return the parcel to us.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array{title: string, description: string, updated_at: string, sections: array<int, array{heading: string, paragraphs: array<int, string>}>}
     */
    public static function cancellationPolicy(): array
    {
        return [
            'title' => 'Cancellation Policy',
            'description' => 'When an order can be cancelled and how any refund is handled.',
            'updated_at' => 'November 2026',
            'sections' => [
                [
                    'heading' => 'Before dispatch',
                    'paragraphs' => [
                        'You can request cancellation from My Orders or by contacting support while the order is still Pending or Processing. We will confirm whether the order can still be stopped before it leaves our warehouse.',
                        'If the cancellation is confirmed before dispatch, any amount already paid is refunded to the original payment method.',
                    ],
                ],
                [
                    'heading' => 'After dispatch',
                    'paragraphs' => [
                        'Once an order has been handed to the delivery partner it cannot normally be cancelled. You may refuse the parcel at delivery or start a return after delivery where the item is eligible.',
                        'Refusing a parcel does not automatically create a return. Please contact support so the return and refund can be recorded correctly.',
                    ],
                ],
                [
                    'heading' => 'Cancellations by KryzonMart',
                    'paragraphs' => [
                        'We may cancel an order if stock becomes unavailable, the delivery address cannot be served, payment cannot be verified, or we suspect fraudulent activity.',
                        'If we cancel an order, we will notify you using the contact details on the order and refund any captured payment.',
                    ],
                ],
                [
                    'heading' => 'Refund timing',
                    'paragraphs' => [
                        'Approved refunds are submitted promptly. The time taken to appear depends on your bank or payment provider and is outside our direct control.',
                        'For cash on delivery orders, refunds are arranged through the method agreed with our support team.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array{title: string, description: string, updated_at: string, sections: array<int, array{heading: string, paragraphs: array<int, string>}>}
     */
    public static function paymentInformation(): array
    {
        return [
            'title' => 'Payment Information',
            'description' => 'How payment works on KryzonMart and what to expect at checkout.',
            'updated_at' => 'November 2026',
            'sections' => [
                [
                    'heading' => 'Available payment method',
                    'paragraphs' => [
                        'KryzonMart currently accepts cash on delivery on eligible orders. The checkout page shows the payment method available for your order before you submit it.',
                        'If online payment is enabled in future, the checkout page will show the provider and its terms before payment is taken.',
                    ],
                ],
                [
                    'heading' => 'Order totals',
                    'paragraphs' => [
                        'Product prices, delivery charges and the final total are recalculated on our servers when you place the order. The amount recorded with the order is the amount that applies.',
                        'Delivery is free on orders of ₹500 or more. Orders below that amount carry a flat delivery fee of ₹49.',
                    ],
                ],
                [
                    'heading' => 'Payment status',
                    'paragraphs' => [
                        'Cash on delivery orders are recorded as unpaid until payment is collected. Your account shows the current payment status for each order.',
                    ],
                ],
                [
                    'heading' => 'Security',
                    'paragraphs' => [
                        'Never send card numbers, passwords or one-time codes through the contact form, chat or email. Our support team will not ask for those details.',
                        'If you believe a payment or account detail has been compromised, contact support immediately and change your account password.',
                    ],
                ],
                [
                    'heading' => 'Invoices',
                    'paragraphs' => [
                        'Where an invoice is available, it is linked to the order in the admin records. Customers can request a copy through support using the order number.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array{title: string, description: string, updated_at: string, sections: array<int, array{heading: string, paragraphs: array<int, string>}>}
     */
    public static function cookiePolicy(): array
    {
        return [
            'title' => 'Cookie Policy',
            'description' => 'How KryzonMart uses cookies and similar browser storage.',
            'updated_at' => 'November 2026',
            'sections' => [
                [
                    'heading' => 'What cookies are',
                    'paragraphs' => [
                        'Cookies are small files stored by your browser. They help a website remember your session, protect forms and keep preferences between visits.',
                    ],
                ],
                [
                    'heading' => 'Cookies we use',
                    'paragraphs' => [
                        'We use essential cookies for authentication, CSRF protection and session security. We also store your light or dark appearance preference and sidebar state.',
                        'Your shopping cart is stored in your browser using local storage so it survives a page refresh. It is not an advertising profile.',
                    ],
                ],
                [
                    'heading' => 'Analytics and advertising',
                    'paragraphs' => [
                        'The current storefront does not load third-party advertising or analytics cookies. If that changes, this policy and any required consent controls will be updated before those cookies are used.',
                    ],
                ],
                [
                    'heading' => 'Managing cookies',
                    'paragraphs' => [
                        'You can block or delete cookies in your browser settings. Blocking essential cookies may prevent sign-in, checkout or other account features from working.',
                        'Clearing browser storage also removes the local shopping cart on that device.',
                    ],
                ],
                [
                    'heading' => 'Contact',
                    'paragraphs' => [
                        'Questions about cookies or personal data can be sent through the Contact page.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array{category: string, question: string, answer: string}>
     */
    public static function faqs(): array
    {
        return [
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
    }

    /**
     * @return array{title: string, description: string, sections: array<int, array{heading: string, paragraphs: array<int, string>}>}
     */
    public static function about(): array
    {
        return [
            'title' => 'About KryzonMart',
            'description' => 'A marketplace built around clear prices, reliable stock and straightforward service.',
            'sections' => [
                [
                    'heading' => 'Shopping without the guesswork',
                    'paragraphs' => [
                        'KryzonMart brings everyday products together in one place, with clear pricing, visible stock and a checkout that explains every charge before you order.',
                        'We work with sellers and suppliers to keep the catalogue useful and the delivery experience dependable.',
                    ],
                ],
                [
                    'heading' => 'What we focus on',
                    'paragraphs' => [
                        'Accurate product information, fair prices and responsive support. If something goes wrong with an order, we want the fix to be easy to find and easy to follow.',
                    ],
                ],
                [
                    'heading' => 'Built for real orders',
                    'paragraphs' => [
                        'Stock and totals are checked on our servers when you check out, so the amount you see is the amount recorded with your order. Your account keeps your order history and delivery details in one place.',
                    ],
                ],
            ],
        ];
    }
}
