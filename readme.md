# Instructions de déploiement

## 1. Lancer Docker

Pour démarrer les conteneurs Docker, utilisez :

```bash
docker compose up -d

## 2. Création des tables PostgreSQL

Les tables suivantes doivent être créées dans PostgreSQL :

- `client`
- `type_vehicule`
- `couleur`
- `type_intervention`
- `slot_garage`
- `vehicule`
- `reparation`
- `intervention_reparation`
- `tarif_intervention`
- `facture`

## 3. Synchronisation Firebase -> PostgreSQL

Pour que les données présentes dans Firebase soient synchronisées automatiquement dans PostgreSQL, utilisez la commande :

```bash
docker logs firestore_listener -f



