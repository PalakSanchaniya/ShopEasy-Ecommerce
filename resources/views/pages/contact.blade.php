@extends('layouts.app')

@section('title', 'Contact Us - ShopEasy')

@section('content')

<style>
/* ===== ShopEasy Contact Page ===== */

.contact-page {
    --contact-primary: #2563eb;
    --contact-dark: #102347;
    --contact-text: #24324a;
    --contact-muted: #68758a;
    background: #f5f8ff;
    color: var(--contact-text);
    padding-bottom: 75px;
}

/* Hero Section */
.contact-page .contact-hero {
    position: relative;
    overflow: hidden;
    text-align: center;
    padding: 75px 24px 85px;
    background: linear-gradient(125deg, #102347 0%, #174b91 58%, #3278df 100%);
    color: #fff;
    border-radius: 0 0 38px 38px;
}

.contact-page .contact-hero::before,
.contact-page .contact-hero::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}

.contact-page .contact-hero::before {
    width: 270px;
    height: 270px;
    right: -65px;
    top: -120px;
    background: rgba(255, 255, 255, .08);
}

.contact-page .contact-hero::after {
    width: 190px;
    height: 190px;
    left: -55px;
    bottom: -105px;
    background: rgba(124, 190, 255, .13);
}

.contact-page .eyebrow {
    display: inline-block;
    padding: 9px 16px;
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 30px;
    background: rgba(255,255,255,.1);
    color: #e1edff;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
}

.contact-page .contact-hero h1 {
    position: relative;
    z-index: 1;
    margin: 20px 0 14px;
    font-size: clamp(38px, 5vw, 58px);
    font-weight: 800;
    letter-spacing: -1.5px;
}

.contact-page .contact-hero > p {
    position: relative;
    z-index: 1;
    max-width: 610px;
    margin: 0 auto;
    color: #e2ecff;
    font-size: 16px;
    line-height: 1.8;
}

/* Main Layout */
.contact-page .contact-container {
    width: min(1120px, calc(100% - 40px));
    margin: -35px auto 0;
    position: relative;
    z-index: 2;
    display: grid;
    grid-template-columns: .9fr 1.1fr;
    gap: 26px;
    align-items: stretch;
}

/* Left Information Card */
/* ===== Premium Dark Contact Information Card ===== */

.contact-page .contact-info {
    position: relative;
    overflow: hidden;
    padding: 38px 30px;
    border-radius: 24px;
    background:
        radial-gradient(ellipse at top right, rgba(50, 115, 220, .28), transparent 45%),
        linear-gradient(145deg, #0b1220 0%, #111e34 52%, #172c4c 100%);
    border: 1px solid rgba(120, 165, 235, .22);
    box-shadow: 0 22px 55px rgba(8, 20, 43, .24);
}

/* Subtle decorative glow */
.contact-page .contact-info::before {
    content: "";
    position: absolute;
    top: -75px;
    right: -75px;
    width: 190px;
    height: 190px;
    border-radius: 50%;
    background: rgba(53, 119, 226, .12);
    filter: blur(4px);
    pointer-events: none;
}

.contact-page .contact-info h2 {
    position: relative;
    color: #ffffff;
    font-size: 28px;
    font-weight: 800;
    letter-spacing: -.6px;
}

.contact-page .contact-info > p {
    position: relative;
    color: #b7c5db;
    line-height: 1.9;
}

/* Information rows */
.contact-page .contact-item {
    position: relative;
    padding: 21px 0;
    border-bottom: 1px solid rgba(173, 198, 235, .15);
    transition: padding-left .25s ease;
}

.contact-page .contact-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.contact-page .contact-item:hover {
    padding-left: 5px;
}

/* Icon tiles */
.contact-page .contact-icon {
    position: relative;
    flex: 0 0 49px;
    width: 49px;
    height: 49px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #254d86, #19365f);
    border: 1px solid rgba(142, 184, 255, .25);
    box-shadow: inset 0 1px 0 rgba(255,255,255,.08);
    font-size: 21px;
    transition: transform .25s ease, background .25s ease;
}

.contact-page .contact-item:hover .contact-icon {
    transform: translateY(-2px);
    background: linear-gradient(145deg, #326bc0, #234d88);
}

.contact-page .contact-item h3 {
    color: #f1f6ff;
    font-size: 16px;
    font-weight: 750;
    margin: 1px 0 8px;
}

.contact-page .contact-item p {
    color: #b0bfd5;
    font-size: 13px;
    line-height: 1.85;
    margin: 0;
}

/* Form card: keep it bright for contrast */
.contact-page .contact-form {
    background: #ffffff;
    border: 1px solid #e1e8f2;
    border-radius: 24px;
    box-shadow: 0 22px 55px rgba(16, 35, 71, .10);
}

/* Mobile spacing */
@media (max-width: 800px) {
    .contact-page .contact-info {
        padding: 29px 24px;
    }
}


/* Right Form Card */
.contact-page .contact-form {
    padding: 36px;
    border: 1px solid #e7edf7;
    border-radius: 24px;
    background: #fff;
    box-shadow: 0 16px 45px rgba(24, 57, 105, .09);
}

.contact-page .contact-form > p {
    margin-bottom: 25px;
}

.contact-page .contact-field {
    margin-bottom: 19px;
}

.contact-page .contact-field label {
    display: block;
    margin-bottom: 8px;
    color: #233652;
    font-size: 13px;
    font-weight: 750;
}

.contact-page .contact-field input,
.contact-page .contact-field textarea {
    display: block;
    width: 100%;
    box-sizing: border-box;
    padding: 13px 15px;
    border: 1px solid #dce5f2;
    border-radius: 12px;
    outline: none;
    background: #f9fbff;
    color: #1d2d46;
    font: inherit;
    font-size: 14px;
    transition: border-color .2s, box-shadow .2s, background .2s;
}

.contact-page .contact-field input {
    min-height: 48px;
}

.contact-page .contact-field textarea {
    min-height: 135px;
    resize: vertical;
}

.contact-page .contact-field input::placeholder,
.contact-page .contact-field textarea::placeholder {
    color: #9aa7ba;
}

.contact-page .contact-field input:focus,
.contact-page .contact-field textarea:focus {
    border-color: #4380ed;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, .10);
}

.contact-page .contact-submit {
    display: flex;
    width: 100%;
    min-height: 51px;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 14px 20px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(110deg, #174b91, #3478e5);
    color: #fff;
    font-size: 15px;
    font-weight: 750;
    cursor: pointer;
    box-shadow: 0 8px 18px rgba(37, 99, 235, .2);
    transition: transform .2s, box-shadow .2s, filter .2s;
}

.contact-page .contact-submit span {
    font-size: 20px;
    transition: transform .2s;
}

.contact-page .contact-submit:hover {
    filter: brightness(1.07);
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(37, 99, 235, .28);
}

.contact-page .contact-submit:hover span {
    transform: translateX(4px);
}

.contact-page .contact-note {
    margin: 16px 0 0;
    color: #7c899c;
    font-size: 11px;
    line-height: 1.7;
    text-align: center;
}

/* Responsive */
@media (max-width: 800px) {
    .contact-page .contact-hero {
        padding: 60px 20px 75px;
    }

    .contact-page .contact-container {
        grid-template-columns: 1fr;
        width: min(600px, calc(100% - 28px));
        gap: 20px;
    }

    .contact-page .contact-info,
    .contact-page .contact-form {
        padding: 27px 23px;
    }
}

@media (max-width: 480px) {
    .contact-page .contact-hero {
        border-radius: 0 0 26px 26px;
    }

    .contact-page .contact-hero > p {
        font-size: 14px;
    }

    .contact-page .contact-info h2,
    .contact-page .contact-form h2 {
        font-size: 23px;
    }

    .contact-page .contact-icon {
        flex-basis: 43px;
        width: 43px;
        height: 43px;
    }
}
</style>

<div class="contact-page">

    <section class="contact-hero">
        <span class="eyebrow">WE'RE HERE TO HELP</span>
        <h1>Let's talk.</h1>
        <p>
            Have a question about ShopEasy, your order, or our products?
            We're here to make your shopping experience easier.
        </p>
    </section>

    <div class="contact-container">

        <section class="contact-info">
            <h2>Get in touch</h2>
            <p>
                Need a little help? Find the right place to get
                information about shopping, orders and products.
            </p>

            <div class="contact-item">
                <div class="contact-icon">💬</div>
                <div>
                    <h3>Customer Support</h3>
                    <p>
                        Have questions about using ShopEasy?
                        We're here to help with your shopping questions.
                    </p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon">📦</div>
                <div>
                    <h3>Orders & Returns</h3>
                    <p>
                        Visit your account's orders section to review
                        your purchases and available return options.
                    </p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon">🛍️</div>
                <div>
                    <h3>Product Assistance</h3>
                    <p>
                        Explore our product catalogue to discover
                        available items and product details.
                    </p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon">💙</div>
                <div>
                    <h3>Your Experience Matters</h3>
                    <p>
                        We aim to keep your online shopping
                        experience simple, smooth and convenient.
                    </p>
                </div>
            </div>
        </section>

        <section class="contact-form">
            <h2>Send us a message</h2>
            <p>
                Fill in the details below to prepare your message
                for the ShopEasy team.
            </p>

            <form id="contactForm"
                  onsubmit="event.preventDefault(); alert('This contact form is not connected to the server yet. Your message has not been sent.');">

                <div class="contact-field">
                    <label for="contact-name">Your name</label>
                    <input id="contact-name" name="name" type="text"
                           placeholder="Enter your full name"
                           autocomplete="name" required>
                </div>

                <div class="contact-field">
                    <label for="contact-email">Email address</label>
                    <input id="contact-email" name="email" type="email"
                           placeholder="you@example.com"
                           autocomplete="email" required>
                </div>

                <div class="contact-field">
                    <label for="contact-subject">Subject</label>
                    <input id="contact-subject" name="subject" type="text"
                           placeholder="What can we help you with?" required>
                </div>

                <div class="contact-field">
                    <label for="contact-message">Your message</label>
                    <textarea id="contact-message" name="message"
                              placeholder="Write your message here..."
                              rows="5" required></textarea>
                </div>

                <button class="contact-submit" type="submit">
                    Send Message <span aria-hidden="true">&rarr;</span>
                </button>

                <p class="contact-note">
                    This form is a visual interface only for now.
                    Messages are not saved or sent until a backend is connected.
                </p>
            </form>
        </section>

    </div>
</div>

@endsection
