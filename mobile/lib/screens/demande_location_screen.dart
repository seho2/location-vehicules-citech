import 'package:flutter/material.dart';

import '../api.dart';

class DemandeLocationScreen extends StatefulWidget {
  final Vehicule vehicule;

  const DemandeLocationScreen({super.key, required this.vehicule});

  @override
  State<DemandeLocationScreen> createState() => _DemandeLocationScreenState();
}

class _DemandeLocationScreenState extends State<DemandeLocationScreen> {
  DateTimeRange? _periode;
  final _lieu = TextEditingController();
  final _commentaire = TextEditingController();
  bool _envoi = false;
  String? _erreur;

  int get _nbJours {
    final p = _periode;
    if (p == null) return 0;
    return p.end.difference(p.start).inDays + 1;
  }

  double get _montant => _nbJours * widget.vehicule.prix;

  String _formatDate(DateTime d) {
    final jour = d.day.toString().padLeft(2, '0');
    final mois = d.month.toString().padLeft(2, '0');
    return '${d.year}-$mois-$jour';
  }

  String _affichageDate(DateTime d) {
    final jour = d.day.toString().padLeft(2, '0');
    final mois = d.month.toString().padLeft(2, '0');
    return '$jour/$mois/${d.year}';
  }

  Future<void> _choisirPeriode() async {
    final maintenant = DateTime.now();
    final aujourdHui = DateTime(maintenant.year, maintenant.month, maintenant.day);
    final resultat = await showDateRangePicker(
      context: context,
      firstDate: aujourdHui,
      lastDate: aujourdHui.add(const Duration(days: 365)),
      initialDateRange: _periode ??
          DateTimeRange(
            start: aujourdHui,
            end: aujourdHui.add(const Duration(days: 2)),
          ),
    );
    if (resultat != null) {
      setState(() => _periode = resultat);
    }
  }

  Future<void> _envoyer() async {
    if (_periode == null) {
      setState(() => _erreur = 'Choisissez la date de début et la date de fin.');
      return;
    }
    if (_lieu.text.trim().isEmpty) {
      setState(() => _erreur = 'Indiquez le lieu de prise en charge.');
      return;
    }
    setState(() {
      _envoi = true;
      _erreur = null;
    });
    try {
      await Api.post('/locations', {
        'vehicule_id': widget.vehicule.id,
        'date_debut': _formatDate(_periode!.start),
        'date_fin': _formatDate(_periode!.end),
        'lieu_prise_en_charge': _lieu.text.trim(),
        'commentaire': _commentaire.text.trim().isEmpty ? null : _commentaire.text.trim(),
      }, authentifie: true);
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Demande envoyée. Vous pouvez suivre son état dans « Mes locations ».')),
      );
      Navigator.of(context).pop(true);
    } catch (e) {
      setState(() => _erreur = e.toString());
    } finally {
      if (mounted) setState(() => _envoi = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Demande de location')),
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(20),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              Text(widget.vehicule.nomComplet, style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
              const SizedBox(height: 4),
              Text('${formatMontant(widget.vehicule.prix)} par jour', style: const TextStyle(color: Color(0xFF2563EB), fontWeight: FontWeight.w600)),
              const SizedBox(height: 20),
              if (_erreur != null)
                Padding(
                  padding: const EdgeInsets.only(bottom: 12),
                  child: Text(_erreur!, style: const TextStyle(color: Colors.red)),
                ),
              OutlinedButton.icon(
                onPressed: _choisirPeriode,
                icon: const Icon(Icons.date_range),
                label: Text(_periode == null
                    ? 'Choisir les dates de location'
                    : 'Du ${_affichageDate(_periode!.start)} au ${_affichageDate(_periode!.end)}'),
                style: OutlinedButton.styleFrom(padding: const EdgeInsets.symmetric(vertical: 14)),
              ),
              const SizedBox(height: 12),
              TextField(
                controller: _lieu,
                decoration: const InputDecoration(labelText: 'Lieu de prise en charge', hintText: 'Agence de Cotonou'),
              ),
              const SizedBox(height: 12),
              TextField(
                controller: _commentaire,
                maxLines: 3,
                decoration: const InputDecoration(labelText: 'Commentaire (facultatif)'),
              ),
              const SizedBox(height: 20),
              Container(
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: const Color(0xFFEFF6FF),
                  borderRadius: BorderRadius.circular(10),
                ),
                child: Column(
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Text('Nombre de jours'),
                        Text('$_nbJours', style: const TextStyle(fontWeight: FontWeight.bold)),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Text('Prix à payer'),
                        Text(_periode == null ? '--' : formatMontant(_montant),
                            style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 18, color: Color(0xFF2563EB))),
                      ],
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 20),
              FilledButton(
                onPressed: _envoi ? null : _envoyer,
                style: FilledButton.styleFrom(padding: const EdgeInsets.symmetric(vertical: 14)),
                child: _envoi
                    ? const SizedBox(height: 20, width: 20, child: CircularProgressIndicator(strokeWidth: 2))
                    : const Text('Envoyer la demande'),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
