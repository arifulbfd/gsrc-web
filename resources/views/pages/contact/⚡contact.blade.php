<?php

use App\Models\Feedback;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Layout('layouts::guest')] class extends Component {
    #[Validate('required|min:5')]
    public $title = '';

    #[Validate('required|min:5')]
    public $description = '';

    #[Validate('required|email')]
    public $email = '';

    #[Validate('required|digits:11')]
    public $phone = '';

    public $user_id = null;

    public function mount()
    {
        $this->user_id = Auth::id();
    }

    public function save()
    {
        $this->validate();

        Feedback::create($this->only(['title', 'description', 'email', 'phone', 'user_id']));
        session()->flash('feddback successfully sent.');

        $this->reset();
    }
};
?>

<section id="contact" aria-labelledby="contact-heading" class="flex flex-row flex-wrap gap-4 items-center justify-center py-20 bg-white dark:bg-zinc-800">
    <div>
        <div class="col-span-2 md:col-span-4 lg:col-span-2" aria-labelledby="footer-product-5-logo">
            <h3 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-3" id="footer-product-5-logo">
                Contact Info</h3>
            <ul>
                <li class="mb-2 leading-6 flex gap-2 items-center">
                    <flux:icon.map-pin />
                    <span>Amin Bazar, Savar, Dhaka -1348, Bangladesh</span>
                </li>
                <li class="mb-2 leading-6 flex gap-2 items-center">
                    <flux:icon.phone />
                    <span>+8801642791171</span>
                </li>
                <li class="mb-2 leading-6 flex gap-2 items-center">
                    <flux:icon.envelope />
                    <span>info@gsrc.com</span>
                </li>
                <li class="mb-2 leading-6 flex gap-2 items-center">
                    <x-icon.facebook/>
                    <a href="http://facebook.com" target="_blank" rel="noopener noreferrer">facebook.com</a>
                </li>
                <li class="mb-2 leading-6 flex gap-2 items-center">
                    <x-icon.linkedin/>
                    <a href="http://linkedin.com" target="_blank" rel="noopener noreferrer">linkedin.com</a>
                </li>
                <li class="mb-2 leading-6 flex gap-2 items-center">
                    <x-icon.telegram/>
                    <a href="http://telegram.com" target="_blank" rel="noopener noreferrer">telegram.com</a>
                </li>
                <li class="mb-2 leading-6 flex gap-2 items-center">
                    <x-icon.whatsapp/>
                    <a href="http://whatsapp.com" target="_blank" rel="noopener noreferrer">whatsapp.com</a>
                </li>
                <li class="mb-2 leading-6 flex gap-2 items-center">
                    <x-icon.youtube/>
                    <a href="http://youtube.com" target="_blank" rel="noopener noreferrer">youtube.com</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 id="contact-heading" class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-3">
                Get in Touch
            </h2>
            <p class="text-lg text-gray-600 dark:text-white max-w-2xl mx-auto">
                Have a question about our courses, research collaborations, or training? Send us a message and we'll
                respond promptly.
            </p>
        </div>

        <div class="max-w-3xl mx-auto bg-gray-50 dark:bg-zinc-700 rounded-2xl p-8 shadow-sm border border-gray-100">
            <form wire:submit="save">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="col-span-3">
                        <label htmlFor="title" class="block text-sm font-medium text-gray-700 dark:text-amber-50">
                            Subject
                        </label>
                        <input id="title" name="title" type="text" required wire:model="title"
                            class="mt-1 block w-full rounded-lg border border-gray-200 bg-white dark:bg-zinc-700 px-4 py-3 text-sm text-gray-900 dark:text-amber-50 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm"
                            placeholder="Subject" aria-required="true" />
                        <div class="text-black dark:text-amber-50 p-2">
                            @error('title')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label htmlFor="email" class="block text-sm font-medium text-gray-700 dark:text-amber-50">
                            Email address
                        </label>
                        <input id="email" name="email" type="email" required wire:model="email"
                            class="mt-1 block w-full rounded-lg border border-gray-200 bg-white dark:bg-zinc-700 dark:text-amber-50 px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm"
                            placeholder="you@example.com" aria-required="true" />
                        <div class="text-black p-2">
                            @error('email')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label htmlFor="phone" class="block text-sm font-medium text-gray-700 dark:text-amber-50">
                            Phone
                        </label>
                        <input id="phone" name="phone" type="text" required wire:model="phone"
                            class="mt-1 block w-full rounded-lg border border-gray-200 bg-white dark:bg-zinc-700 dark:text-amber-50 px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm"
                            placeholder="0123456789" aria-required="true" />

                        <div class="text-black p-2">
                            @error('phone')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <label htmlFor="message" class="block text-sm font-medium text-gray-700 dark:text-amber-50">
                        Message
                    </label>
                    <textarea id="message" name="message" required wire:model="description"
                        class="mt-1 block w-full rounded-lg border border-gray-200 bg-white dark:bg-zinc-700 dark:text-amber-50 px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm resize-y"
                        placeholder="Tell us about your inquiry..." aria-required="true"></textarea>

                    <div class="text-black p-2">
                        @error('description')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-between gap-4">
                    <button type="submit" wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors disabled:opacity-60">
                        Send Message
                    </button>

                    <div class="text-sm text-gray-500 dark:text-amber-50">
                        Or email us directly at
                        <a href="mailto:info@gsrc.edu" class="text-blue-600 hover:underline">
                            info@gsrcbd.com
                        </a>
                    </div>
                </div>

                <p class="sr-only" aria-live="polite" aria-atomic="true">
                    Status messages will appear in toasts.
                </p>
            </form>
        </div>
    </div>
</section>
