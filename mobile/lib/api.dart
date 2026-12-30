import 'dart:async';
import 'dart:convert';

import 'package:flutter/foundation.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:http/http.dart' as http;

// Adresse de l'API :
// - par defaut : API de production sur Vercel (HTTPS) ;
// - en local : flutter run --dart-define=API_URL=http://10.0.2.2:8000/api
const String _apiUrlParDefaut = 'https://citech-location-api.vercel.app/api';
const Duration _delaiMax = Duration(seconds: 20);

final String apiBaseUrl = String.fromEnvironment(
  'API_URL',
  defaultValue: _apiUrlParDefaut,
).replaceAll(RegExp(r'/+$'), '');

const FlutterSecureStorage _stockageSecurise = FlutterSecureStorage();

class ApiException implements Exception {
  final String message;
  final int? status;

  ApiException(this.message, [this.status]);

  @override
  String toString() => message;
}

class Session {
  static String? token;
  static Map<String, dynamic>? user;

  static Future<void> charger() async {
    token = await _stockageSecurise.read(key: 'token');
    final userJson = await _stockageSecurise.read(key: 'user');
    user = userJson != null ? jsonDecode(userJson) as Map<String, dynamic> : null;
  }

  static Future<void> enregistrer(String nouveauToken, Map<String, dynamic> nouvelUtilisateur) async {
    token = nouveauToken;
    user = nouvelUtilisateur;
    await _stockageSecurise.write(key: 'token', value: nouveauToken);
    await _stockageSecurise.write(key: 'user', value: jsonEncode(nouvelUtilisateur));
  }

  static Future<void> deconnecter() async {
    token = null;
    user = null;
    await _stockageSecurise.delete(key: 'token');
    await _stockageSecurise.delete(key: 'user');
  }

  static bool get connecte => token != null && token!.isNotEmpty;
}

class Api {
  static Future<dynamic> _requete(
    String methode,
    String chemin, {
    Map<String, dynamic>? corps,
    bool authentifie = false,
  }) async {
    final uri = Uri.parse('$apiBaseUrl$chemin');
    final entetes = <String, String>{
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    };
    if (authentifie && Session.token != null) {
      entetes['Authorization'] = 'Bearer ${Session.token}';
    }

    late http.Response reponse;
    try {
      switch (methode) {
        case 'GET':
          reponse = await http.get(uri, headers: entetes).timeout(_delaiMax);
          break;
        case 'POST':
          reponse = await http.post(uri, headers: entetes, body: jsonEncode(corps ?? {})).timeout(_delaiMax);
          break;
        case 'PUT':
          reponse = await http.put(uri, headers: entetes, body: jsonEncode(corps ?? {})).timeout(_delaiMax);
          break;
        case 'PATCH':
          reponse = await http.patch(uri, headers: entetes, body: jsonEncode(corps ?? {})).timeout(_delaiMax);
          break;
        default:
          throw ApiException('Méthode non supportée');
      }
    } catch (e) {
      if (e is ApiException) rethrow;
      // On garde le detail technique dans les journaux (flutter run / logcat)
      // pour pouvoir diagnostiquer, et un message clair pour l'utilisateur.
      debugPrint('Erreur reseau vers $uri : $e');
      if (e is TimeoutException) {
        throw ApiException("Le serveur ne repond pas ($apiBaseUrl). Réessayez dans un instant.");
      }
      throw ApiException("Impossible de joindre le serveur ($apiBaseUrl). Vérifiez que le backend est lancé et que l'adresse de l'API est correcte.");
    }

    dynamic donnees;
    if (reponse.body.isNotEmpty) {
      try {
        donnees = jsonDecode(utf8.decode(reponse.bodyBytes));
      } catch (_) {
        donnees = null;
      }
    }

    if (reponse.statusCode >= 200 && reponse.statusCode < 300) {
      return donnees;
    }

    String message = 'Erreur ${reponse.statusCode}';
    if (donnees is Map) {
      if (donnees['errors'] is Map && (donnees['errors'] as Map).isNotEmpty) {
        final premiere = (donnees['errors'] as Map).values.first;
        if (premiere is List && premiere.isNotEmpty) {
          message = premiere.first.toString();
        }
      } else if (donnees['message'] != null) {
        message = donnees['message'].toString();
      }
    }
    throw ApiException(message, reponse.statusCode);
  }

  static Future<dynamic> get(String chemin, {bool authentifie = false}) =>
      _requete('GET', chemin, authentifie: authentifie);

  static Future<dynamic> post(String chemin, Map<String, dynamic> corps, {bool authentifie = false}) =>
      _requete('POST', chemin, corps: corps, authentifie: authentifie);

  static Future<dynamic> put(String chemin, Map<String, dynamic> corps, {bool authentifie = false}) =>
      _requete('PUT', chemin, corps: corps, authentifie: authentifie);

  static Future<dynamic> patch(String chemin, {Map<String, dynamic>? corps, bool authentifie = false}) =>
      _requete('PATCH', chemin, corps: corps, authentifie: authentifie);
}

class Vehicule {
  final int id;
  final String marque;
  final String modele;
  final String immatriculation;
  final int annee;
  final String carburant;
  final String boite;
  final int nbPlaces;
  final String prixJour;
  final String? photoUrl;
  final String statut;
  final String? categorieLibelle;

  Vehicule({
    required this.id,
    required this.marque,
    required this.modele,
    required this.immatriculation,
    required this.annee,
    required this.carburant,
    required this.boite,
    required this.nbPlaces,
    required this.prixJour,
    this.photoUrl,
    required this.statut,
    this.categorieLibelle,
  });

  double get prix => double.tryParse(prixJour) ?? 0;
  String get nomComplet => '$marque $modele';

  factory Vehicule.fromJson(Map<String, dynamic> json) {
    return Vehicule(
      id: json['id'],
      marque: json['marque'] ?? '',
      modele: json['modele'] ?? '',
      immatriculation: json['immatriculation'] ?? '',
      annee: int.tryParse('${json['annee']}') ?? 0,
      carburant: json['carburant'] ?? '',
      boite: json['boite'] ?? '',
      nbPlaces: int.tryParse('${json['nb_places']}') ?? 0,
      prixJour: '${json['prix_jour'] ?? '0'}',
      photoUrl: json['photo_url'],
      statut: json['statut'] ?? '',
      categorieLibelle: json['categorie'] is Map ? json['categorie']['libelle'] : null,
    );
  }
}

class Location {
  final int id;
  final int nbJours;
  final String montantTotal;
  final String statut;
  final String dateDebut;
  final String dateFin;
  final String lieuPriseEnCharge;
  final String? motifRefus;
  final String? commentaire;
  final Vehicule? vehicule;

  Location({
    required this.id,
    required this.nbJours,
    required this.montantTotal,
    required this.statut,
    required this.dateDebut,
    required this.dateFin,
    required this.lieuPriseEnCharge,
    this.motifRefus,
    this.commentaire,
    this.vehicule,
  });

  static const Map<String, String> libelles = {
    'en_attente': 'En attente',
    'validee': 'Acceptée',
    'refusee': 'Refusée',
    'en_cours': 'En cours',
    'terminee': 'Terminée',
    'annulee': 'Annulée',
  };

  String get libelleStatut => libelles[statut] ?? statut;
  bool get annulable => statut == 'en_attente';

  factory Location.fromJson(Map<String, dynamic> json) {
    return Location(
      id: json['id'],
      nbJours: int.tryParse('${json['nb_jours']}') ?? 0,
      montantTotal: '${json['montant_total'] ?? '0'}',
      statut: json['statut'] ?? '',
      dateDebut: '${json['date_debut']}'.split('T').first,
      dateFin: '${json['date_fin']}'.split('T').first,
      lieuPriseEnCharge: json['lieu_prise_en_charge'] ?? '',
      motifRefus: json['motif_refus'],
      commentaire: json['commentaire'],
      vehicule: json['vehicule'] is Map ? Vehicule.fromJson(Map<String, dynamic>.from(json['vehicule'])) : null,
    );
  }
}

String formatMontant(double montant) {
  final entier = montant.round();
  final texte = entier.toString();
  final buffer = StringBuffer();
  for (int i = 0; i < texte.length; i++) {
    if (i > 0 && (texte.length - i) % 3 == 0) buffer.write(' ');
    buffer.write(texte[i]);
  }
  return '${buffer.toString()} FCFA';
}

String formatDateFr(String dateIso) {
  final morceaux = dateIso.split('-');
  if (morceaux.length != 3) return dateIso;
  return '${morceaux[2]}/${morceaux[1]}/${morceaux[0]}';
}
