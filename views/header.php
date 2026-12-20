<?php
$hardwareWallets = [
    // Os quatro modelos físicos da Ledger — mesmos slugs/preços da linha.
    'Ledger Nano S Plus' => ['ledger-nano-s-plus', 'ledger-nano-s-plus.png', '79', '99'],
    'Ledger Nano X' => ['ledger-nano-x', 'ledger-nano-x.png', '149', '179'],
    'Ledger Stax' => ['ledger-stax', 'ledger-stax.png', '279', '299'],
    'Ledger Flex' => ['ledger-flex', 'ledger-flex.png', '279', '299'],
];
$learningCards = [
    'knowledge' => ['/pt-br/guides', 'learn-knowledge-base.29sg6jh5eg5bv.png'],
    'blog' => ['/pt-br/blog', 'learn-blog.38enu87di_qi6.png'],
    'support' => ['/pt-br/support', 'learn-support.0ex4in5xqmklq.png'],
];
$productLinks = [
    'allProducts' => ['/pt-br/store', 'LedgerDevices'],
    'bundles' => ['/pt-br/store#bundles', 'ShoppingBag'],
    'accessories' => ['/pt-br/store#accessories', 'Gem'],
];
$learningLinks = [
    'privacy' => ['/pt-br/why-ledger-is-secure', 'ShieldCheck'],
    'about' => ['/pt-br/company', 'HandHeart'],
    'forum' => ['https://forum.ledger.io/', 'ChatsCircle'],
];
?>
<!-- Navigation and footer share the original vector marks. -->
<svg class="shell-symbols" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><defs>
<symbol id="shell-mark" viewBox="0 0 20 28"><path d="M16.452 6.498C16.452 2.946 13.376 0 9.63 0S2.807 2.948 2.807 6.498v2.076H0v14.939L9.628 28l9.634-4.487V8.64h-2.808zm-10.166 0c0-1.675 1.471-3.015 3.344-3.015s3.345 1.34 3.345 3.015v2.076h-6.69zM15.382 21.1l-5.754 2.682-5.753-2.68v-8.978h11.507z" fill="currentColor"></path></symbol>
<symbol id="shell-menu-icon" viewBox="0 0 32 32"><path d="M28 16a1 1 0 0 1-1 1H5a1 1 0 0 1 0-2h22a1 1 0 0 1 1 1M5 9h22a1 1 0 1 0 0-2H5a1 1 0 0 0 0 2m22 14H5a1 1 0 0 0 0 2h22a1 1 0 0 0 0-2" fill="currentColor"></path></symbol>
<symbol id="shell-search-icon" viewBox="0 0 24 24"><path d="m21.53 20.469-4.694-4.693a8.261 8.261 0 1 0-1.06 1.06l4.694 4.695a.75.75 0 0 0 1.061 0 .75.75 0 0 0 0-1.062zM3.75 10.5a6.75 6.75 0 1 1 6.75 6.75 6.76 6.76 0 0 1-6.75-6.75" fill="currentColor"></path></symbol>
<symbol id="shell-cart-icon" viewBox="0 0 24 24"><path d="M20.826 5.52a.75.75 0 0 0-.576-.27H5.126l-.458-2.518A1.5 1.5 0 0 0 3.192 1.5H1.5a.75.75 0 0 0 0 1.5h1.688l2.396 13.152c.07.39.243.755.5 1.057a2.625 2.625 0 1 0 4.162.791h4.258a2.625 2.625 0 1 0 2.37-1.5H7.798a.75.75 0 0 1-.738-.616l-.297-1.634h10.875a2.25 2.25 0 0 0 2.214-1.848l1.14-6.268a.75.75 0 0 0-.165-.615M9 19.124a1.125 1.125 0 1 1-2.25 0 1.125 1.125 0 0 1 2.25 0m9 0a1.125 1.125 0 1 1-2.25 0 1.125 1.125 0 0 1 2.25 0m.375-6.99a.75.75 0 0 1-.74.615H6.488l-1.09-6H19.35z" fill="currentColor"></path></symbol>
<symbol id="shell-caret" viewBox="0 0 16 16"><path d="m13.354 6.354-5 5a.5.5 0 0 1-.707 0l-5-5A.5.5 0 0 1 3 5.5h10a.5.5 0 0 1 .354.854" fill="currentColor"></path></symbol>
<symbol id="shell-XLogoAlt" viewBox="0 0 24 24"><path d="M17.176 3.75h2.76l-6.03 6.989L21 20.25h-5.554l-4.35-5.768-4.98 5.768h-2.76l6.45-7.476L3 3.75h5.696l3.932 5.272zm-.969 14.825h1.529L7.865 5.337H6.223z" fill="currentColor"></path></symbol>
<symbol id="shell-RedditLogo" viewBox="0 0 24 24"><path d="M23.25 9.75a3 3 0 0 0-4.963-2.268c-1.57-.834-3.446-1.339-5.405-1.455l.487-2.923 1.661.255a2.25 2.25 0 1 0 .268-1.476l-2.438-.375a.75.75 0 0 0-.853.618l-.645 3.889c-2.047.088-4.014.599-5.649 1.467a3 3 0 0 0-3.992 4.476A5.6 5.6 0 0 0 1.5 13.5c0 2.056 1.125 3.97 3.179 5.389C6.644 20.25 9.245 21 11.999 21c2.756 0 5.355-.75 7.322-2.111 2.054-1.418 3.179-3.333 3.179-5.389 0-.522-.075-1.041-.22-1.542a3.02 3.02 0 0 0 .97-2.208m-6-7.5a.75.75 0 1 1 0 1.5.75.75 0 0 1 0-1.5m3.762 8.792a.75.75 0 0 0-.308.938c.195.483.295.999.296 1.52 0 1.549-.899 3.026-2.531 4.156-1.718 1.188-4.016 1.845-6.469 1.845s-4.75-.657-6.469-1.845C3.899 16.526 3 15.049 3 13.501a4.1 4.1 0 0 1 .294-1.516.75.75 0 0 0-.306-.938 1.5 1.5 0 1 1 1.975-2.179.75.75 0 0 0 .98.209l.034-.021C7.635 8.053 9.772 7.5 11.999 7.5c2.225 0 4.363.553 6.022 1.556l.039.023a.75.75 0 0 0 .974-.211 1.5 1.5 0 1 1 1.975 2.174zM8.25 13.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3m9-1.5a1.5 1.5 0 1 1-3.001 0 1.5 1.5 0 0 1 3 0zm-1.587 4.148a.75.75 0 0 1-.311 1.015 7.14 7.14 0 0 1-6.704 0 .75.75 0 0 1-.311-1.015.75.75 0 0 1 1.015-.311 5.64 5.64 0 0 0 5.296 0 .75.75 0 0 1 1.015.311" fill="currentColor"></path></symbol>
<symbol id="shell-InstagramLogo" viewBox="0 0 24 24"><path d="M12 7.5a4.5 4.5 0 1 0 4.5 4.5A4.505 4.505 0 0 0 12 7.5m0 7.5a3 3 0 1 1 0-6 3 3 0 0 1 0 6m4.5-12.75h-9A5.255 5.255 0 0 0 2.25 7.5v9a5.26 5.26 0 0 0 5.25 5.25h9a5.26 5.26 0 0 0 5.25-5.25v-9a5.26 5.26 0 0 0-5.25-5.25m3.75 14.25a3.75 3.75 0 0 1-3.75 3.75h-9a3.75 3.75 0 0 1-3.75-3.75v-9A3.75 3.75 0 0 1 7.5 3.75h9a3.75 3.75 0 0 1 3.75 3.75zM18 7.125a1.125 1.125 0 1 1-2.25 0 1.125 1.125 0 0 1 2.25 0" fill="currentColor"></path></symbol>
<symbol id="shell-FacebookLogoAlt" viewBox="0 0 24 24"><path d="M3 12.045c0 4.478 3.24 8.186 7.515 8.955l.053-.044-.008-.001v-6.377H8.31v-2.533h2.25v-1.99c0-2.26 1.44-3.527 3.51-3.527.63 0 1.35.09 1.98.18v2.307h-1.17c-1.08 0-1.35.543-1.35 1.267v1.763h2.385l-.405 2.533h-1.98v6.377l-.082.015.037.03C17.76 20.231 21 16.523 21 12.045 21 7.07 16.95 3 12 3s-9 4.07-9 9.045" fill="currentColor"></path></symbol>
<symbol id="shell-TiktokLogo" viewBox="0 0 24 24"><path d="M21 6.75a4.505 4.505 0 0 1-4.5-4.5.75.75 0 0 0-.75-.75H12a.75.75 0 0 0-.75.75v12.375a1.875 1.875 0 1 1-2.678-1.695.75.75 0 0 0 .428-.678V8.25a.75.75 0 0 0-.881-.739c-3.346.596-5.869 3.655-5.869 7.114a7.125 7.125 0 1 0 14.25 0v-3.723A9.7 9.7 0 0 0 21 12a.75.75 0 0 0 .75-.75V7.5a.75.75 0 0 0-.75-.75m-.75 3.716a8.2 8.2 0 0 1-4.062-1.514.75.75 0 0 0-1.188.61v5.063a5.625 5.625 0 1 1-11.25 0c0-2.428 1.56-4.606 3.75-5.4v2.594a3.374 3.374 0 1 0 5.25 2.806V3h2.297a6.01 6.01 0 0 0 5.203 5.203z" fill="currentColor"></path></symbol>
<symbol id="shell-YoutubeLogo" viewBox="0 0 32 32"><path d="m20.555 15.168-6-4A1 1 0 0 0 13 12v8a1 1 0 0 0 1.555.832l6-4a1 1 0 0 0 0-1.665M15 18.13v-4.256L18.198 16zm14.291-9.44a3 3 0 0 0-1.811-2.05C23.195 4.985 16.375 5 16 5S8.805 4.985 4.52 6.64a3 3 0 0 0-1.811 2.05C2.385 9.938 2 12.218 2 16s.385 6.063.709 7.31a3 3 0 0 0 1.811 2.051C8.625 26.945 15.05 27 15.918 27h.165c.867 0 7.296-.055 11.397-1.639a3 3 0 0 0 1.811-2.051c.324-1.25.709-3.527.709-7.31s-.385-6.062-.709-7.31m-1.936 14.125a1 1 0 0 1-.596.686c-3.957 1.528-10.685 1.5-10.75 1.5H16c-.068 0-6.791.025-10.75-1.5a1 1 0 0 1-.596-.686C4.35 21.674 4 19.571 4 16s.35-5.674.645-6.809a1 1 0 0 1 .596-.691C9.056 7.026 15.45 7 15.973 7h.033c.068 0 6.798-.022 10.75 1.5a1 1 0 0 1 .596.686C27.65 10.326 28 12.43 28 16s-.35 5.674-.645 6.809z" fill="currentColor"></path></symbol>
<symbol id="shell-SpotifyLogo" viewBox="0 0 32 32"><path d="M16 3a13 13 0 1 0 13 13A13.013 13.013 0 0 0 16 3m0 24a11 11 0 1 1 11-11 11.01 11.01 0 0 1-11 11m3.884-5.782a1 1 0 0 1-1.352.416 5.35 5.35 0 0 0-5.065 0 1 1 0 0 1-.934-1.768 7.42 7.42 0 0 1 6.935 0 1 1 0 0 1 .416 1.352m4-7a1.003 1.003 0 0 1-1.354.41 13.83 13.83 0 0 0-13.057 0 1 1 0 1 1-.943-1.764 15.83 15.83 0 0 1 14.943 0 1 1 0 0 1 .41 1.356zm-2 3.5a1 1 0 0 1-1.353.412 9.63 9.63 0 0 0-9.06 0 1 1 0 0 1-.94-1.765 11.63 11.63 0 0 1 10.94 0 1 1 0 0 1 .412 1.355z" fill="currentColor"></path></symbol>
<symbol id="shell-satoshilabs" viewBox="160 160 724 170"><path d="M389.302 265.814c-12.799 0-18.557-6.403-18.557-14.729l.642-.637h7.679l.637.637c0 4.481 2.557 7.046 10.241 7.046 5.742 0 8.958-1.922 8.958-5.746 0-4.481-2.563-5.745-11.521-7.04-8.957-1.296-15.994-4.482-15.994-13.445 0-6.403 5.116-12.164 17.273-12.164s17.278 5.745 17.278 13.444l-.636.637h-7.684l-.637-.637c0-3.844-1.921-5.745-8.958-5.745-5.742 0-7.678 1.922-7.678 4.486 0 3.839 2.558 5.119 11.515 6.404s15.999 5.118 15.999 14.102c0 7.046-5.121 13.45-18.557 13.45zm67.829-.642h-5.742l-.637-.643-3.199-8.32-1.284-.643h-16.01l-1.279.643-3.2 8.32-.642.643h-5.742l-.642-.643v-6.398l14.72-37.136.637-.643h8.321l.642.643 14.72 37.136v6.398l-.642.643zm-18.557-33.266h-.616l-5.742 15.366.642.637H443.7l.642-.637-5.742-15.366zm62.076-3.871h-12.8l-.642.643v35.851l-.636.643h-7.679l-.642-.643v-35.851l-.637-.643h-12.799l-.637-.642v-6.398l.637-.643h35.835l.637.643v6.398zm32.635 37.779c-13.436 0-21.757-9.605-21.757-23.055s8.321-23.044 21.757-23.044 21.757 9.6 21.757 23.044-8.32 23.055-21.757 23.055m0-38.421c-8.315 0-12.799 6.403-12.799 15.366s4.484 15.372 12.799 15.372c8.316 0 12.8-6.404 12.8-15.372s-4.479-15.366-12.8-15.366m53.114 38.421c-12.794 0-18.557-6.403-18.557-14.729l.642-.637h7.679l.642.637c0 4.481 2.557 7.046 10.236 7.046 5.742 0 8.958-1.922 8.958-5.746 0-4.481-2.558-5.745-11.521-7.04-8.963-1.296-15.994-4.482-15.994-13.445 0-6.403 5.121-12.164 17.278-12.164s17.273 5.745 17.273 13.444l-.637.637h-7.678l-.642-.637c0-3.844-1.916-5.745-8.958-5.745-5.742 0-7.679 1.922-7.679 4.486 0 3.839 2.558 5.119 11.521 6.404s15.994 5.118 15.994 14.102c0 7.046-5.116 13.45-18.557 13.45zm69.755-.642h-7.684l-.637-.643v-17.926l-.642-.642h-17.278l-.637.642v17.926l-.642.643h-7.679l-.637-.643v-43.534l.637-.643h7.679l.642.643v16.646l.637.637h17.278l.642-.637v-16.646l.637-.643h7.684l.636.643v43.534zm26.878 0h-7.679l-.642-.643v-43.534l.642-.643h7.679l.636.643v43.534zm47.992 0h-28.798l-.637-.643v-43.534l.637-.643h7.678l.642.643v35.851l.637.642h19.841l.637.643v6.398zm49.914 0h-5.742l-.637-.643-3.199-8.32-1.279-.643h-16l-1.279.643-3.21 8.32-.642.643h-5.742l-.637-.643v-6.398l14.715-37.136.642-.643h8.316l.642.643 14.715 37.136v6.398l-.637.643zm-18.557-33.266h-.642l-5.742 15.366.637.637h10.878l.643-.637-5.742-15.366zm55.671 33.266h-21.757l-.642-.643v-43.534l.642-.643h20.478c6.4 0 12.795 3.202 12.795 11.528 0 4.481-1.916 8.32-6.395 9.6v.642c5.116 1.28 7.679 5.124 7.679 10.885 0 8.963-6.4 12.165-12.8 12.165m-2.557-37.137h-10.242l-.637.643v8.973l.637.643h10.242c3.836 0 5.115-2.565 5.115-5.124 0-3.202-1.279-5.124-5.115-5.124zm0 17.926h-10.242l-.637.642v10.243l.637.642h10.242c4.478 0 6.399-1.922 6.399-5.745s-1.921-5.745-6.399-5.745zm46.713 19.853c-12.799 0-18.557-6.403-18.557-14.729l.637-.637h7.684l.637.637c0 4.481 2.563 7.046 10.236 7.046 5.742 0 8.963-1.922 8.963-5.746 0-4.481-2.563-5.745-11.52-7.04-8.958-1.296-16-4.482-16-13.445 0-6.403 5.121-12.164 17.278-12.164 12.158 0 17.279 5.745 17.279 13.444l-.642.637h-7.674l-.642-.637c0-3.844-1.921-5.745-8.957-5.745-5.742 0-7.679 1.922-7.679 4.486 0 3.839 2.558 5.119 11.515 6.404s16 5.118 16 14.102c0 7.046-5.121 13.45-18.558 13.45zm-615.505-60.473-.642-.642h-20.703l-.632.626v69.447l-.636.637h-11.975l-.6.601v7.51l.657.653h20.708l.611-.606v-69.514l.59-.59h12.016l.606-.606zm9.401-.642h7.496l.626.626v69.447l.637.637h11.974l.606.601v7.51l-.658.653h-20.707l-.611-.606v-78.231z" fill="currentColor"></path><path d="M244.855 326.668c-45.002 0-81.615-36.634-81.615-81.668s36.613-81.668 81.615-81.668 81.62 36.64 81.62 81.668-36.613 81.668-81.62 81.668m0-154.577c-40.194 0-72.866 32.707-72.866 72.909s32.688 72.909 72.866 72.909 72.866-32.728 72.866-72.909-32.709-72.909-72.866-72.909" fill="currentColor"></path></symbol>
<symbol id="shell-ShieldCheck" viewBox="0 0 20 20"><path d="M16.25 3.126H3.75a1.25 1.25 0 0 0-1.25 1.25v4.592c0 7.001 5.923 9.324 7.11 9.718.253.086.527.086.78 0 1.189-.394 7.11-2.717 7.11-9.718V4.376a1.25 1.25 0 0 0-1.25-1.25m0 5.843c0 6.127-5.184 8.173-6.25 8.53-1.057-.353-6.25-2.398-6.25-8.53V4.376h12.5zm-9.817 2.1a.625.625 0 0 1 .884-.885l1.433 1.432 3.933-3.933a.626.626 0 0 1 .884.884l-4.375 4.376a.625.625 0 0 1-.884 0z" fill="currentColor"></path></symbol>
<symbol id="shell-HandHeart" viewBox="0 0 20 20"><path d="M17.995 11.02a1.9 1.9 0 0 0-1.454-.372c1.467-1.482 2.209-2.954 2.209-4.398 0-2.068-1.663-3.75-3.708-3.75a3.72 3.72 0 0 0-2.854 1.309A3.72 3.72 0 0 0 9.333 2.5c-2.045 0-3.708 1.682-3.708 3.75 0 .86.253 1.695.786 2.578a2.5 2.5 0 0 0-1.152.656L3.49 11.25H1.25A1.25 1.25 0 0 0 0 12.5v3.125a1.25 1.25 0 0 0 1.25 1.25h8.125a.6.6 0 0 0 .152-.019l5-1.25a1 1 0 0 0 .093-.03l3.036-1.293.035-.016a1.922 1.922 0 0 0 .307-3.247zM9.332 3.75a2.43 2.43 0 0 1 2.276 1.484.625.625 0 0 0 1.157 0 2.43 2.43 0 0 1 2.276-1.484c1.332 0 2.458 1.145 2.458 2.5 0 1.524-1.234 3.249-3.567 4.992l-.867.2a2.187 2.187 0 0 0-2.129-2.692H7.867c-.675-.91-.991-1.71-.991-2.5 0-1.355 1.126-2.5 2.458-2.5M1.25 12.5h1.875v3.125H1.25zm15.893.642-2.969 1.264-4.877 1.22H4.375v-3.493l1.768-1.768a1.24 1.24 0 0 1 .884-.366h3.91a.938.938 0 0 1 0 1.875H8.75a.625.625 0 0 0 0 1.25h2.5a.7.7 0 0 0 .14-.016l5.234-1.203.024-.007a.672.672 0 0 1 .493 1.243z" fill="currentColor"></path></symbol>
<symbol id="shell-ChatsCircle" viewBox="0 0 20 20"><path d="M18.108 14.635a6.25 6.25 0 0 0-4.86-8.964A6.25 6.25 0 1 0 1.89 10.885l-.599 2.095a1.094 1.094 0 0 0 1.35 1.352l2.096-.598a6.2 6.2 0 0 0 2.014.596 6.25 6.25 0 0 0 8.507 3.154l2.095.598a1.093 1.093 0 0 0 1.352-1.351zm-13.003-2.12a.63.63 0 0 0-.468-.052l-2.064.59.59-2.064a.63.63 0 0 0-.053-.468 5 5 0 1 1 8.74-4.863 6.26 6.26 0 0 0-5.6 6.217q0 .562.102 1.117a5 5 0 0 1-1.247-.476m11.733 2.224.59 2.064-2.064-.59a.63.63 0 0 0-.469.053 4.996 4.996 0 1 1 1.998-1.998.63.63 0 0 0-.056.471m-5.588-3.802a.937.937 0 1 1-1.875 0 .937.937 0 0 1 1.875 0m4.375 0a.938.938 0 1 1-1.875 0 .938.938 0 0 1 1.875 0" fill="currentColor"></path></symbol>
<symbol id="shell-ArrowUpRight" viewBox="0 0 16 16"><path d="M12.5 4v6.5a.5.5 0 1 1-1 0V5.207l-7.146 7.147a.5.5 0 0 1-.708-.708L10.793 4.5H5.5a.5.5 0 0 1 0-1H12a.5.5 0 0 1 .5.5" fill="currentColor"></path></symbol>
<symbol id="shell-LedgerDevices" viewBox="0 0 20 20"><path clip-rule="evenodd" d="M6.875 5.938A.94.94 0 0 1 7.813 5h4.375a.94.94 0 0 1 .938.938v4.375a.94.94 0 0 1-.938.938H7.813a.94.94 0 0 1-.938-.938zm1.25.313V10h3.75V6.25z" fill="currentColor" fill-rule="evenodd"></path><path clip-rule="evenodd" d="M6.875 1.25a2.5 2.5 0 0 0-2.5 2.5h-1.25A1.875 1.875 0 0 0 1.25 5.625v5.332a4.4 4.4 0 0 0 .495 2.021l1.266 2.431a1.57 1.57 0 0 0 1.386.842h1.574q.189.298.402.582L7.25 18a1.88 1.88 0 0 0 1.5.75h2.5a1.88 1.88 0 0 0 1.5-.75l.877-1.169q.212-.283.402-.582h1.574a1.57 1.57 0 0 0 1.386-.841l1.266-2.431a4.4 4.4 0 0 0 .496-2.021V5.625a1.875 1.875 0 0 0-1.875-1.875h-1.25a2.5 2.5 0 0 0-2.5-2.5zm7.5 2.5a1.25 1.25 0 0 0-1.25-1.25h-6.25a1.25 1.25 0 0 0-1.25 1.25v6.823a9.8 9.8 0 0 0 .79 3.85 8 8 0 0 0 .958 1.658l.877 1.169a.63.63 0 0 0 .5.25h2.5a.63.63 0 0 0 .5-.25l.877-1.169a8 8 0 0 0 .958-1.658 9.75 9.75 0 0 0 .79-3.85zM4.375 5h-1.25a.625.625 0 0 0-.625.625v5.332a3.1 3.1 0 0 0 .353 1.443l1.267 2.431a.32.32 0 0 0 .277.168h.906l-.037-.084a11 11 0 0 1-.891-4.342zm11.25 0h1.25a.625.625 0 0 1 .625.625v5.332a3.1 3.1 0 0 1-.353 1.443l-1.267 2.431a.32.32 0 0 1-.277.168h-.906l.037-.084a11 11 0 0 0 .891-4.342z" fill="currentColor" fill-rule="evenodd"></path></symbol>
<symbol id="shell-ShoppingBag" viewBox="0 0 20 20"><path d="M16.875 3.125H3.125a1.25 1.25 0 0 0-1.25 1.25v11.25a1.25 1.25 0 0 0 1.25 1.25h13.75a1.25 1.25 0 0 0 1.25-1.25V4.375a1.25 1.25 0 0 0-1.25-1.25m0 1.25v1.25H3.125v-1.25zm0 11.25H3.125v-8.75h13.75zM13.75 8.75a3.75 3.75 0 0 1-7.5 0 .625.625 0 0 1 1.25 0 2.5 2.5 0 0 0 5 0 .625.625 0 1 1 1.25 0" fill="currentColor"></path></symbol>
<symbol id="shell-Gem" viewBox="0 0 20 20"><path d="m19.218 7.713-4.375-5a.62.62 0 0 0-.468-.213h-8.75a.63.63 0 0 0-.47.213l-4.374 5a.625.625 0 0 0 .013.839l8.75 9.375a.625.625 0 0 0 .914 0l8.75-9.375a.625.625 0 0 0 .01-.839M17.372 7.5h-3.31L11.25 3.75h2.841zM5.826 8.75l2.354 5.885L2.688 8.75zm7 0L10 15.817 7.173 8.75zM7.5 7.5 10 4.166 12.5 7.5zm6.673 1.25h3.138l-5.492 5.885zm-8.265-5H8.75L5.937 7.5h-3.31z" fill="currentColor"></path></symbol>
<symbol id="shell-close-icon" viewBox="0 0 32 32"><path d="m7 7 18 18M25 7 7 25" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/></symbol>
<symbol id="shell-globe-icon" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/></g></symbol>
</defs></svg>
<aside id="notification-bar" class="shell-promotion" aria-label="<?= e(t('shell.nav.offerLabel')) ?>">
    <?php foreach ([false, true] as $isMarqueeCopy): ?>
        <span class="shell-offer"<?= $isMarqueeCopy ? ' aria-hidden="true"' : '' ?>><?= e(t('shell.offer.text')) ?> <a href="<?= e(siteHref('/pt-br/store')) ?>"<?= $isMarqueeCopy ? ' tabindex="-1"' : '' ?>><?= e(t('shell.offer.shop')) ?></a></span>
    <?php endforeach; ?>
</aside>
<nav id="nav-header" class="shell-nav" aria-label="<?= e(t('shell.nav.main')) ?>">
    <a class="shell-skip" href="#main-content"><?= e(t('shell.nav.skiptocontent')) ?></a>
    <div class="shell-bar">
        <div class="shell-brand-group">
            <a href="<?= e(siteHref('/pt-br')) ?>" class="shell-logo" aria-label="<?= e(t('shell.nav.home')) ?>">
                <svg class="shell-mark" aria-hidden="true"><use href="#shell-mark"/></svg>
                <svg class="shell-wordmark" aria-hidden="true"><use href="#shell-wordmark"/></svg>
            </a>
            <button type="button" class="shell-mobile-button" aria-expanded="false" aria-controls="shell-menu" data-label-open="<?= e(t('shell.nav.menu')) ?>" data-label-close="<?= e(t('shell.nav.closeMenu')) ?>" aria-label="<?= e(t('shell.nav.menu')) ?>">
                <svg aria-hidden="true"><use href="#shell-menu-icon"/></svg>
            </button>
            <div class="shell-menu" id="shell-menu">
                <a class="shell-access-online" href="<?= e(localizedPath('connection-guide', $locale)) ?>"><?= e(t('ui.accessOnline')) ?></a>
                <details class="shell-drop" data-shell-hover>
                    <summary><?= e(t('shell.nav.products')) ?> <svg aria-hidden="true"><use href="#shell-caret"/></svg></summary>
                    <div class="shell-panel shell-products">
                        <div class="shell-products-title">
                            <h2><?= e(t('shell.nav.wallets')) ?></h2>
                            <a href="<?= e(siteHref('/pt-br/compare')) ?>"><?= e(t('shell.nav.compare')) ?> <svg aria-hidden="true"><use href="#shell-ArrowUpRight"/></svg></a>
                        </div>
                        <div class="shell-wallets">
                            <?php foreach ($hardwareWallets as $model => [$slug, $image, $price, $previousPrice]): ?>
                                <a href="<?= e(siteHref('/pt-br/' . $slug)) ?>">
                                    <?php if ($slug === 'ledger-flex'): ?><span class="shell-new"><?= e(t('shell.nav.new')) ?></span><?php endif; ?>
                                    <img src="<?= e(asset('/_next/static/media/' . $image)) ?>" alt="" width="160" height="160">
                                    <strong><?= e($model) ?></strong>
                                    <span>USD <?= e($price) ?> <s>USD <?= e($previousPrice) ?></s></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <div class="shell-side-links">
                            <p><?= e(t('shell.nav.discover')) ?></p>
                            <?php foreach ($productLinks as $label => [$href, $icon]): ?>
                                <a href="<?= e(siteHref($href)) ?>"><svg aria-hidden="true"><use href="#shell-<?= e($icon) ?>"/></svg><?= e(t('shell.nav.' . $label)) ?></a>
                            <?php endforeach; ?>
                            <a class="shell-promo-card" href="<?= e(siteHref('/pt-br/store')) ?>"><?= e(t('shell.offer.menu')) ?> <strong><?= e(t('shell.offer.discount')) ?></strong></a>
                        </div>
                    </div>
                </details>
                <a href="<?= e(siteHref('https://shop.ledger.com/pages/ledger-wallet')) ?>"><?= e(t('shell.nav.app')) ?></a>
                <a href="<?= e(siteHref('/pt-br/coins')) ?>"><?= e(t('shell.nav.coins')) ?></a>
                <details class="shell-drop" data-shell-hover>
                    <summary><?= e(t('shell.nav.learnSupport')) ?> <svg aria-hidden="true"><use href="#shell-caret"/></svg></summary>
                    <div class="shell-panel shell-learn">
                        <?php foreach ($learningCards as $label => [$href, $image]): ?>
                            <a class="shell-learn-card" href="<?= e(siteHref($href)) ?>">
                                <img src="<?= e(asset('/_next/static/media/' . $image)) ?>" width="166" height="184" alt="">
                                <strong><?= e(t('shell.nav.' . $label)) ?></strong><span><?= e(t('shell.nav.' . $label . 'Detail')) ?></span>
                            </a>
                        <?php endforeach; ?>
                        <div class="shell-side-links">
                            <p><?= e(t('shell.nav.discover')) ?></p>
                            <a href="<?= e(localizedPath('connection-guide', $locale)) ?>"><svg aria-hidden="true"><use href="#shell-LedgerDevices"/></svg><?= e(t('guide.title')) ?></a>
                            <?php foreach ($learningLinks as $label => [$href, $icon]): ?>
                                <a href="<?= e(siteHref($href)) ?>"><svg aria-hidden="true"><use href="#shell-<?= e($icon) ?>"/></svg><?= e(t('shell.nav.' . $label)) ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </details>
                <details class="shell-drop shell-mobile-language">
                    <summary><?= e($locales[$locale]['label']) ?> <svg aria-hidden="true"><use href="#shell-caret"/></svg></summary>
                    <div class="shell-panel shell-language-options">
                        <?php foreach ($locales as $targetLocale => $optionLanguage): ?>
                            <a data-switch-locale href="<?= e(languageHref($targetLocale)) ?>" lang="<?= e($optionLanguage['lang']) ?>" hreflang="<?= e($optionLanguage['lang']) ?>"<?= $targetLocale === $locale ? ' aria-current="true"' : '' ?>><?= e($optionLanguage['label']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </details>
            </div>
        </div>
        <div class="shell-actions">
            <button type="button" class="shell-search-button" aria-haspopup="dialog" aria-controls="shell-search-dialog" aria-label="<?= e(t('shell.search.title')) ?>">
                <span class="shell-tablet-search"><?= e(t('shell.search.short')) ?></span><span class="shell-desktop-search"><?= e(t('shell.search.long')) ?></span>
                <svg aria-hidden="true"><use href="#shell-search-icon"/></svg>
            </button>
            <div class="shell-tools">
                <details class="shell-language shell-drop">
                    <summary aria-label="<?= e(t('shell.nav.language') . ' · ' . $locales[$locale]['label']) ?>"><svg class="shell-language-icon" aria-hidden="true"><use href="#shell-globe-icon"/></svg><span><?= e($locales[$locale]['label']) ?></span><svg aria-hidden="true"><use href="#shell-caret"/></svg></summary>
                    <div class="shell-panel shell-language-options">
                        <?php foreach ($locales as $targetLocale => $optionLanguage): ?>
                            <a data-switch-locale href="<?= e(languageHref($targetLocale)) ?>" lang="<?= e($optionLanguage['lang']) ?>" hreflang="<?= e($optionLanguage['lang']) ?>"<?= $targetLocale === $locale ? ' aria-current="true"' : '' ?>><?= e($optionLanguage['label']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </details>
                <a class="shell-cart" href="<?= e(siteHref('/pt-br/cart')) ?>" aria-label="<?= e(t('shell.nav.cart')) ?>">
                    <svg aria-hidden="true"><use href="#shell-cart-icon"/></svg>
                    <span class="shell-cart-text"><?= e(t('shell.nav.cart')) ?></span>
                    <span class="shell-count" aria-hidden="true">0</span>
                </a>
            </div>
        </div>
    </div>
</nav>
<dialog id="shell-search-dialog" class="shell-dialog" aria-labelledby="shell-search-title">
    <div class="shell-dialog-heading">
        <h2 id="shell-search-title"><?= e(t('shell.search.title')) ?></h2>
        <button type="button" data-dialog-close aria-label="<?= e(t('shell.search.close')) ?>">×</button>
    </div>
    <label for="shell-query" class="sr-only"><?= e(t('shell.search.pages')) ?></label>
    <input type="search" id="shell-query" placeholder="<?= e(t('shell.search.long')) ?>" autocomplete="off">
    <ul id="shell-results">
        <?php foreach ($routes as $href => $searchPage): ?>
            <li data-search-description="<?= e(($searchPage['heading'] ?? '') . ' ' . $searchPage['description']) ?>"><a href="<?= e($href) ?>"><?= e(explode(' | ', $searchPage['title'])[0]) ?></a></li>
        <?php endforeach; ?>
    </ul>
    <p id="shell-empty" role="status" hidden><?= e(t('shell.search.empty')) ?></p>
</dialog>
