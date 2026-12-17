=== Fand Unit Price ===
Contributors: fandevelop
Tags: woocommerce, prix unitaire, prix au kilo, prix au litre, wcfm
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Affiche le prix unitaire (au kg, au litre, au mètre ou au mètre carré) sur les fiches produit WooCommerce, calculé à partir de la quantité nette. Compatible WCFM.

== Description ==

Fand Unit Price affiche le prix unitaire de vos produits (prix au kilogramme, au litre, au mètre ou au mètre carré) sur la fiche produit. Vous saisissez une fois la quantité nette du produit, et le prix est calculé à partir du prix actuel à chaque affichage de la page : un changement de prix ou une promotion ne laisse jamais une valeur périmée.

Utile pour l'alimentation, les produits pour animaux, les boissons, le vrac, les tissus, les revêtements de sol et tout produit vendu en quantité donnée.

**Fonctionnalités**

* Quantité nette et unité (g, kg, ml, cl, l, cm, m, m²) sur les produits simples et sur chaque variation. Une variation sans quantité propre reprend les valeurs du produit parent.
* Prix unitaire au kg, au litre, au mètre ou au mètre carré. Pour les poids et les volumes, vous pouvez choisir une référence de 100 g ou de 100 ml.
* Calculé à partir du prix actif (promotions comprises) et des réglages d'affichage des taxes de WooCommerce.
* Les produits variables affichent « À partir de » le prix unitaire le plus bas quand chaque variation a une quantité nette, et le prix unitaire de la variation choisie quand une variation est sélectionnée.
* Format d'affichage modifiable, par exemple `{price} / {unit}` ou `({price} par {unit})`.
* Rien ne s'affiche si aucune quantité nette n'est renseignée, ou si la quantité nette est exactement égale à l'unité de référence (par exemple 1 kg), car le prix unitaire serait identique au prix total.
* Compatible avec WCFM Frontend Manager : champs quantité nette et unité dans l'éditeur de produit du vendeur (onglet Livraison et variations).
* Compatible avec les thèmes classiques et les thèmes bloc. Le plugin n'ajoute aucun CSS : c'est votre thème qui gère l'apparence.
* Compatible avec le stockage des commandes haute performance de WooCommerce (HPOS).


Le prix unitaire s'affiche sur la fiche produit. Les listes de produits, le panier et la commande ne sont pas couverts dans cette version.

L'extension n'effectue aucune requête externe et ne modifie ni les prix, ni les commandes, ni les stocks.

Les produits qui doivent afficher un prix unitaire dépendent des règles de votre pays. Cette extension calcule et affiche le prix unitaire que vous configurez ; elle ne décide pas si un produit est concerné.

**Pour les développeurs**

Le rendu peut être modifié avec le filtre `fandup_unit_price_html`. L'élément utilise la classe CSS `fandup-unit-price`.

== Installation ==

1. Vérifiez que WooCommerce est installé et activé.
2. Envoyez le dossier `fand-unit-price` dans `/wp-content/plugins/`, ou installez l'extension depuis l'écran Extensions.
3. Activez l'extension.
4. Modifiez un produit, ouvrez l'onglet Expédition et renseignez la Quantité nette (par exemple 250) et son unité (par exemple g). Pour les variations, ouvrez la variation et remplissez les mêmes champs, ou laissez-les vides pour utiliser les valeurs du parent.
5. Facultatif : allez dans WooCommerce > Réglages > Produits pour choisir les unités de référence et le format d'affichage.

== Frequently Asked Questions ==

= Le prix unitaire ne s'affiche pas. =

Vérifiez que le produit a une quantité nette et une unité, que la quantité nette n'est pas exactement égale à l'unité de référence (par exemple 1 kg), et que le produit a un prix. Pour un produit variable, chaque variation visible doit avoir une quantité nette (la sienne ou celle du parent) pour afficher le prix « À partir de ». Videz ensuite votre cache.

= Le prix unitaire est-il mis à jour pendant une promotion ? =

Oui. Il est calculé à partir du prix actif à chaque affichage de la page.

= Les taxes sont-elles incluses ? =

Il suit vos réglages d'affichage des taxes de WooCommerce pour les pages produit.

= Utilise-t-il le poids d'expédition ? =

Non. Le poids d'expédition inclut souvent l'emballage. Le prix unitaire repose sur la quantité nette que vous saisissez.

= Est-ce compatible avec WCFM ? =

Oui. Les champs Quantité nette et unité sont ajoutés à l'onglet Livraison de l'éditeur de produit WCFM et à chaque variation. Une variation laissée vide utilise les valeurs du produit parent.

= Peut-on afficher le prix unitaire dans la boutique, le panier et la commande ? =

Pas dans cette version.

= Que se passe-t-il à la désinstallation ? =

Les réglages de l'extension sont supprimés. Les quantités nettes enregistrées sur les produits sont conservées.

= L'extension rend-elle ma boutique conforme à la réglementation sur le prix unitaire ? =

L'extension vous aide à afficher un prix unitaire, mais vous restez responsable du respect des règles applicables à vos produits et à votre pays. En cas de doute, consultez la réglementation ou l'autorité compétente.

== Screenshots ==

1. Prix unitaire affiché sous le formulaire d'ajout au panier sur une fiche produit.
2. Champs quantité nette et unité dans l'onglet Expédition du produit.
3. Quantité nette et unité sur une variation.
4. Unités de référence et format d'affichage dans WooCommerce > Réglages > Produits.
5. Champs quantité nette et unité dans l'éditeur de produit WCFM, sur le produit et sur chaque variation.

== Changelog ==

= 1.0.0 =
* Première version publique.

== Upgrade Notice ==

= 1.0.0 =
Première version publique.
