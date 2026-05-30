<?php include 'includes/header.php'; ?>

<?php
// PHP array of FAQs
$faqs = [
    [
        'question' => 'How do I place an order?',
        'answer' => 'To place an order, simply browse our product categories, add the items you want to your cart, and proceed to checkout. You will be prompted to enter your shipping and payment information.'
    ],
    [
        'question' => 'What payment methods do you accept?',
        'answer' => 'We accept a variety of payment methods, including major credit cards (Visa, MasterCard, American Express), PayPal, and other secure payment gateways. All payments are processed securely.'
    ],
    [
        'question' => 'How can I track my order?',
        'answer' => 'Once your order has shipped, you will receive an email with a tracking number and a link to the carrier\'s website. You can use this to track the status of your delivery.'
    ],
    [
        'question' => 'What is your return policy?',
        'answer' => 'Our return policy allows you to return items within 30 days of purchase for a full refund or exchange. The item must be unused and in its original packaging. Please see our dedicated Returns Policy page for more details.'
    ]
];
?>

<div class="container mx-auto px-6 py-12">
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg p-8">
        <h1 class="text-4xl md:text-5xl font-extrabold text-center text-gray-800 mb-8">
            Frequently Asked Questions
        </h1>
        
        <div class="space-y-4">
            <?php foreach ($faqs as $faq): ?>
                <div class="border-b border-gray-200 py-4">
                    <button class="w-full flex justify-between items-center text-left" type="button" aria-expanded="false" aria-controls="faq-<?= htmlspecialchars($faq['question']) ?>">
                        <span class="font-semibold text-lg text-gray-700"><?= htmlspecialchars($faq['question']) ?></span>
                        <i class="fas fa-chevron-down text-gray-500 transition-transform duration-300"></i>
                    </button>
                    <div class="mt-2 hidden text-gray-600">
                        <?= htmlspecialchars($faq['answer']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
    // Simple JavaScript for the accordion functionality
    document.querySelectorAll('[aria-expanded]').forEach(button => {
        button.addEventListener('click', () => {
            const isExpanded = button.getAttribute('aria-expanded') === 'true';
            button.setAttribute('aria-expanded', !isExpanded);
            button.nextElementSibling.classList.toggle('hidden');
            button.querySelector('i').classList.toggle('rotate-180');
        });
    });
</script>

<?php include 'includes/footer.php'; ?>