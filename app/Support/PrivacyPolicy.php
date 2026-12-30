<?php

namespace App\Support;

/**
 * Décrit ce que le site collecte réellement. À mettre à jour si un formulaire,
 * un cookie ou un service externe est ajouté.
 */
class PrivacyPolicy
{
    public static function sections(string $locale = 'fr'): array
    {
        return $locale === 'en' ? self::en() : self::fr();
    }

    protected static function fr(): array
    {
        return [
            ['Les informations que vous nous envoyez', [
                'Le formulaire de contact nous transmet par email votre nom, votre adresse email, l’objet et votre message.',
                'La demande de devis enregistre dans notre base de données votre nom, votre adresse email, votre type de projet et vos besoins. Le téléphone, l’entreprise, le budget et le délai sont facultatifs. Nous recevons aussi ces informations par email.',
            ]],
            ['Pourquoi nous les utilisons', [
                'Nous les utilisons pour répondre à votre message, préparer votre devis et assurer le suivi de votre projet.',
            ]],
            ['Les cookies', [
                'Le site dépose uniquement les cookies nécessaires à son fonctionnement : un cookie de session et un cookie qui protège les formulaires contre les envois frauduleux.',
                'Votre navigateur garde aussi en mémoire que vous avez fermé le message sur les cookies. Le site n’utilise ni outil de mesure d’audience, ni publicité.',
            ]],
            ['Les données techniques', [
                'Pour limiter les envois abusifs, votre adresse IP et une empreinte de votre adresse email servent à compter les envois de formulaires pendant une heure.',
                'La police d’écriture du site est chargée depuis Google Fonts : Google reçoit donc votre adresse IP lors de la visite. Si vous nous écrivez par WhatsApp, les règles de confidentialité de WhatsApp s’appliquent.',
            ]],
            ['Combien de temps nous les gardons', [
                'Nous gardons votre demande le temps de la traiter et de suivre votre projet. Vous pouvez en demander la suppression à tout moment.',
            ]],
            ['Vos droits', [
                'Vous pouvez demander à consulter, corriger ou supprimer les informations qui vous concernent en écrivant à judel@fintchweb.com.',
            ]],
        ];
    }

    protected static function en(): array
    {
        return [
            ['The information you send us', [
                'The contact form emails us your name, your email address, the subject and your message.',
                'The quote request form stores your name, email address, project type and needs in our database. Phone number, company, budget and timeline are optional. We also receive this information by email.',
            ]],
            ['Why we use it', [
                'We use it to answer your message, prepare your quote and follow up on your project.',
            ]],
            ['Cookies', [
                'The site only sets the cookies it needs to work: a session cookie and a cookie that protects the forms against fraudulent submissions.',
                'Your browser also remembers that you have closed the cookie notice. The site uses no audience measurement tools and no advertising.',
            ]],
            ['Technical data', [
                'To limit abuse, your IP address and a fingerprint of your email address are used to count form submissions for one hour.',
                'The site’s typeface is loaded from Google Fonts, so Google receives your IP address when you visit. If you write to us on WhatsApp, WhatsApp’s own privacy rules apply.',
            ]],
            ['How long we keep it', [
                'We keep your request for as long as it takes to handle it and follow your project. You can ask us to delete it at any time.',
            ]],
            ['Your rights', [
                'You can ask to see, correct or delete the information we hold about you by writing to judel@fintchweb.com.',
            ]],
        ];
    }
}
