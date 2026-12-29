import 'package:flutter/material.dart';

import '../api.dart';

class MesLocationsScreen extends StatefulWidget {
  const MesLocationsScreen({super.key});

  @override
  State<MesLocationsScreen> createState() => _MesLocationsScreenState();
}

class _MesLocationsScreenState extends State<MesLocationsScreen> {
  List<Location> _locations = [];
  bool _chargement = true;
  String? _erreur;

  @override
  void initState() {
    super.initState();
    _charger();
  }

  Future<void> _charger() async {
    setState(() {
      _chargement = true;
      _erreur = null;
    });
    try {
      final res = await Api.get('/locations', authentifie: true);
      if (!mounted) return;
      setState(() {
        _locations = List<dynamic>.from(res).map((e) => Location.fromJson(Map<String, dynamic>.from(e))).toList();
      });
    } catch (e) {
      if (mounted) setState(() => _erreur = e.toString());
    } finally {
      if (mounted) setState(() => _chargement = false);
    }
  }

  Future<void> _annuler(Location location) async {
    final confirmer = await showDialog<bool>(
      context: context,
      builder: (_) => AlertDialog(
        title: const Text('Annuler la demande'),
        content: const Text('Voulez-vous vraiment annuler cette demande de location ?'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context, false), child: const Text('Non')),
          FilledButton(onPressed: () => Navigator.pop(context, true), child: const Text('Oui, annuler')),
        ],
      ),
    );
    if (confirmer != true) return;
    try {
      await Api.patch('/locations/${location.id}/annuler', authentifie: true);
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Demande annulée.')));
      _charger();
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Color _couleurStatut(String statut) {
    switch (statut) {
      case 'validee':
        return Colors.green;
      case 'en_cours':
        return Colors.blue;
      case 'en_attente':
        return Colors.orange;
      case 'refusee':
      case 'annulee':
        return Colors.red;
      default:
        return Colors.grey;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Mes locations')),
      body: _chargement
          ? const Center(child: CircularProgressIndicator())
          : _erreur != null
              ? Center(
                  child: Padding(
                    padding: const EdgeInsets.all(24),
                    child: Column(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Text(_erreur!, textAlign: TextAlign.center),
                        const SizedBox(height: 12),
                        FilledButton(onPressed: _charger, child: const Text('Réessayer')),
                      ],
                    ),
                  ),
                )
              : _locations.isEmpty
                  ? const Center(child: Text('Vous n\'avez encore aucune demande de location.'))
                  : RefreshIndicator(
                      onRefresh: _charger,
                      child: ListView.builder(
                        padding: const EdgeInsets.all(12),
                        itemCount: _locations.length,
                        itemBuilder: (context, i) {
                          final l = _locations[i];
                          final couleur = _couleurStatut(l.statut);
                          return Card(
                            margin: const EdgeInsets.only(bottom: 12),
                            child: Padding(
                              padding: const EdgeInsets.all(14),
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Row(
                                    children: [
                                      Expanded(
                                        child: Text(l.vehicule?.nomComplet ?? 'Voiture #${l.id}',
                                            style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                                      ),
                                      Container(
                                        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                                        decoration: BoxDecoration(
                                          color: couleur.withOpacity(0.15),
                                          borderRadius: BorderRadius.circular(20),
                                        ),
                                        child: Text(l.libelleStatut,
                                            style: TextStyle(color: couleur, fontWeight: FontWeight.w600, fontSize: 12)),
                                      ),
                                    ],
                                  ),
                                  const SizedBox(height: 8),
                                  Text('Du ${formatDateFr(l.dateDebut)} au ${formatDateFr(l.dateFin)} (${l.nbJours} jours)'),
                                  const SizedBox(height: 4),
                                  Text('Lieu : ${l.lieuPriseEnCharge}', style: const TextStyle(color: Colors.grey, fontSize: 13)),
                                  const SizedBox(height: 4),
                                  Text('Montant : ${formatMontant(double.tryParse(l.montantTotal) ?? 0)}',
                                      style: const TextStyle(fontWeight: FontWeight.w600)),
                                  if (l.statut == 'refusee' && l.motifRefus != null && l.motifRefus!.isNotEmpty)
                                    Padding(
                                      padding: const EdgeInsets.only(top: 8),
                                      child: Text('Motif du refus : ${l.motifRefus}',
                                          style: const TextStyle(color: Colors.red)),
                                    ),
                                  if (l.annulable)
                                    Padding(
                                      padding: const EdgeInsets.only(top: 10),
                                      child: Align(
                                        alignment: Alignment.centerRight,
                                        child: OutlinedButton(
                                          onPressed: () => _annuler(l),
                                          child: const Text('Annuler la demande'),
                                        ),
                                      ),
                                    ),
                                ],
                              ),
                            ),
                          );
                        },
                      ),
                    ),
    );
  }
}
