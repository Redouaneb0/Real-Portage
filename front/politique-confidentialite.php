<?php
$pageTitle = 'Politique de confidentialité — Real Portage';
$currentPage = 'confidentialite';
require __DIR__ . '/includes/header.php';
?>

<main class="pt-32 pb-24 px-6">
  <div class="max-w-3xl mx-auto">
    <div class="font-['IBM_Plex_Mono'] text-xs tracking-[0.18em] uppercase text-amber-600 mb-3">Informations légales</div>
    <h1 class="font-['Fraunces'] text-4xl font-semibold text-emerald-950 mb-4">Politique de confidentialité</h1>
    <p class="text-stone-500 text-sm mb-10">
      Cette politique explique comment Real Portage collecte, utilise et protège vos données personnelles,
      conformément au Règlement Général sur la Protection des Données (RGPD).
    </p>

    <div class="prose prose-stone max-w-none space-y-8 text-stone-600 text-sm leading-relaxed">

      <section>
        <h2 class="font-['Fraunces'] text-xl font-semibold text-emerald-950 mb-3">1. Responsable du traitement</h2>
        <p>
          Le responsable du traitement des données collectées sur ce site est <strong>Real Portage</strong>
          [raison sociale complète], dont le siège social est situé [adresse]. Pour toute question relative
          à vos données personnelles : [email dédié — ex. donnees@realportage.fr].
        </p>
      </section>

      <section>
        <h2 class="font-['Fraunces'] text-xl font-semibold text-emerald-950 mb-3">2. Données collectées</h2>
        <p>Selon votre profil et votre utilisation de la plateforme, nous collectons :</p>
        <ul class="list-disc list-inside space-y-1 mt-2">
          <li><strong>Données de compte</strong> : adresse email, mot de passe (haché, jamais stocké en clair) ;</li>
          <li><strong>Données d'identité</strong> : nom, prénom, date de naissance, téléphone ;</li>
          <li><strong>Données professionnelles</strong> (formateurs) : spécialités, biographie, diplômes, expérience ;</li>
          <li><strong>Données relatives aux apprenants</strong> (saisies par l'administrateur) : identité, coordonnées, établissement, formation suivie ;</li>
          <li><strong>Documents déposés</strong> : bulletins de paie, attestations, CV, et autres documents (dont certains, comme une ordonnance, peuvent constituer des données de santé — catégorie particulière de données faisant l'objet d'une protection renforcée) ;</li>
          <li><strong>Données techniques</strong> : adresse IP (à des fins de sécurité, notamment en cas de tentative de connexion suspecte).</li>
        </ul>
      </section>

      <section>
        <h2 class="font-['Fraunces'] text-xl font-semibold text-emerald-950 mb-3">3. Finalités du traitement</h2>
        <ul class="list-disc list-inside space-y-1">
          <li>Gestion des comptes utilisateurs et de l'authentification ;</li>
          <li>Organisation et suivi des formations (planning, créneaux, ressources pédagogiques) ;</li>
          <li>Gestion administrative des formateurs (transmission des bulletins de paie, documents contractuels) ;</li>
          <li>Sécurisation de la plateforme (lutte contre les tentatives de connexion frauduleuses) ;</li>
          <li>Réponse aux demandes de contact.</li>
        </ul>
      </section>

      <section>
        <h2 class="font-['Fraunces'] text-xl font-semibold text-emerald-950 mb-3">4. Base légale</h2>
        <p>Les traitements réalisés reposent sur :</p>
        <ul class="list-disc list-inside space-y-1 mt-2">
          <li><strong>L'exécution du contrat</strong> (ou des mesures précontractuelles) liant le formateur à Real Portage ;</li>
          <li><strong>Le respect d'obligations légales</strong>, notamment en matière sociale et de paie ;</li>
          <li><strong>Le consentement</strong> de l'utilisateur pour le dépôt volontaire de certains documents personnels ;</li>
          <li><strong>L'intérêt légitime</strong> de Real Portage à sécuriser sa plateforme et ses données.</li>
        </ul>
      </section>

      <section>
        <h2 class="font-['Fraunces'] text-xl font-semibold text-emerald-950 mb-3">5. Destinataires des données</h2>
        <p>
          Les données sont accessibles uniquement aux personnes habilitées de Real Portage (administrateurs),
          et à l'utilisateur concerné pour ses propres données (accès strictement limité à son propre compte,
          contrôlé techniquement à chaque consultation). Aucune donnée n'est cédée ou vendue à des tiers.
        </p>
      </section>

      <section>
        <h2 class="font-['Fraunces'] text-xl font-semibold text-emerald-950 mb-3">6. Durée de conservation</h2>
        <p>
          Les données sont conservées pendant la durée de la relation avec Real Portage, puis archivées ou
          supprimées conformément aux durées légales applicables (notamment en matière de conservation des
          documents sociaux et de paie — généralement 5 ans, sous réserve des obligations légales en vigueur).
          [À préciser/valider selon la réglementation applicable au moment de la mise en production.]
        </p>
      </section>

      <section>
        <h2 class="font-['Fraunces'] text-xl font-semibold text-emerald-950 mb-3">7. Sécurité des données</h2>
        <p>Real Portage met en œuvre les mesures techniques suivantes pour protéger vos données :</p>
        <ul class="list-disc list-inside space-y-1 mt-2">
          <li>Mots de passe hachés (jamais stockés en clair) ;</li>
          <li>Protection contre les tentatives de connexion frauduleuses (blocage temporaire après plusieurs échecs) ;</li>
          <li>Contrôle d'accès strict : chaque utilisateur ne peut consulter que ses propres données et documents ;</li>
          <li>Protection contre les attaques applicatives courantes (injections, falsification de requêtes) ;</li>
          <li>Vérification du contenu réel des fichiers déposés avant enregistrement ;</li>
          <li>Accès aux fichiers déposés (documents, bulletins de paie) soumis à vérification systématique des droits, sans lien d'accès direct.</li>
        </ul>
      </section>

      <section>
        <h2 class="font-['Fraunces'] text-xl font-semibold text-emerald-950 mb-3">8. Vos droits</h2>
        <p>Conformément au RGPD, vous disposez des droits suivants sur vos données personnelles :</p>
        <ul class="list-disc list-inside space-y-1 mt-2">
          <li>Droit d'accès à vos données ;</li>
          <li>Droit de rectification des données inexactes ;</li>
          <li>Droit à l'effacement (« droit à l'oubli »), dans les limites prévues par la loi ;</li>
          <li>Droit à la limitation du traitement ;</li>
          <li>Droit à la portabilité de vos données ;</li>
          <li>Droit d'opposition, pour motif légitime.</li>
        </ul>
        <p class="mt-2">
          Pour exercer ces droits, contactez-nous à [email dédié]. Vous disposez également du droit
          d'introduire une réclamation auprès de la CNIL (<a href="https://www.cnil.fr" target="_blank" rel="noopener" class="text-amber-600 hover:text-amber-700 font-medium">www.cnil.fr</a>).
        </p>
      </section>

      <section>
        <h2 class="font-['Fraunces'] text-xl font-semibold text-emerald-950 mb-3">9. Cookies</h2>
        <p>
          Ce site utilise uniquement un cookie de session, strictement nécessaire au fonctionnement de la
          connexion (maintien de votre session le temps de votre navigation). Ce cookie ne collecte aucune
          donnée à des fins publicitaires ou de suivi, et n'est soumis à aucun consentement préalable au
          titre de la réglementation applicable aux cookies (exemption cookies strictement nécessaires).
        </p>
      </section>

      <p class="text-xs text-stone-400 pt-6 border-t border-black/10">Dernière mise à jour : [date]</p>
    </div>
  </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>