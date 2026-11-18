# Architecture and Database Design

## Unnormalized source

The assigned source relation is:

```text
zoo_raw_feeding(
  log_id, animal_tag_id, animal_species, enclosure_zone, keeper_name,
  feed_type, feed_quantity_kg, feeding_time, health_condition,
  vet_check_required, log_date
)
```

Each row represents one feeding event. Although the supplied columns do not contain literal array/repeating columns, multiple events for an animal appear as repeated rows; those rows also repeat descriptive facts about the animal, its enclosure, the keeper, and the feed type. Repeated names and labels can drift (for example, inconsistent enclosure or feed spelling), and corrections must otherwise be made in multiple historical rows. The event facts—quantity, date, time, observed condition, and veterinary flag—belong to the feeding event rather than to the animal or reference entities.

## Functional dependencies and decomposition

Under the scenario's assumptions, the source has these dependencies:

```text
log_id -> animal_tag_id, keeper_name, feed_type, feed_quantity_kg,
          feeding_time, health_condition, vet_check_required, log_date
animal_tag_id -> animal_species, enclosure_zone
```

The natural-language keeper and feed labels do not provide safe stable keys, so the normalized schema introduces surrogate IDs for them and stores their IDs in each feeding event. It also introduces `enclosure_id` on the animal instead of repeating `enclosure_zone` on every feeding row.

| 3NF table | Attributes | Purpose and relationships |
|---|---|---|
| `enclosures` | `id`, `zone_name` | One row per enclosure; has many animals. |
| `zookeepers` | `id`, `name` | One row per keeper; has many feeding logs. |
| `animals` | `id`, `animal_tag_id`, `species`, `enclosure_id` | One row per animal; belongs to an enclosure and has many feeding logs. |
| `feed_types` | `id`, `name` | One row per feed type; has many feeding logs. |
| `feeding_logs` | `id` (surrogate for source `log_id`), `animal_id`, `zookeeper_id`, `feed_type_id`, `feed_quantity_kg`, `feeding_date`, `feeding_time`, `health_condition`, `vet_check_required` | One row per feeding event; belongs to an animal, keeper, and feed type. |

This is the five-table zoo-domain schema limit. `users`, `cache`, and `jobs` are Laravel infrastructure tables, not additional tables in the normalized zoo domain.

All non-key attributes in these tables describe the key for that table: animal characteristics depend on the animal key, enclosure names on the enclosure key, keeper names on the keeper key, feed names on the feed key, and event measurements/observations on the feeding-log key. The transitive dependency from an event to animal details, enclosure details, keeper details, and feed details is replaced by foreign keys. Unique constraints protect animal tags, enclosure names, and feed names; indexes support species lookups and animal/date feeding totals. Foreign-key delete policies prevent removing referenced enclosures, keepers, or feed types; deleting an animal cascades to its feeding history.

## Laravel implementation

- Five domain migrations create the normalized tables with typed columns, indexes, unique constraints, and foreign keys.
- Eloquent models express the `belongsTo` and `hasMany` relationships.
- `StoreAnimalRequest`, `UpdateAnimalRequest`, `StoreFeedingLogRequest`, and `UpdateFeedingLogRequest` validate input and provide domain-specific validation messages.
- `AnimalController` and `FeedingLogController` expose `index`, `create`, `store`, and `update` behavior for the two focus models. Lists are paginated and eager-load their related records.
- `ZooService` owns animal-tag normalization, HTML stripping and trimming, quantity formatting, feeding-limit validation, veterinary-flag enforcement, and transactional writes.

## Business rules

1. Animal tag IDs are trimmed and stored uppercase.
2. Health-condition input is stripped of HTML and trimmed.
3. A feeding quantity is positive and stored to three decimal places.
4. A daily limit is looked up by species in `config/zoo.php`. The sum of an animal's feed quantities for that date cannot exceed the configured limit; a missing or invalid limit rejects the write rather than silently allowing it.
5. A `Poor` health condition always sets `vet_check_required` to true, even if the request submits false.

The values currently in `config/zoo.php` are demo placeholders, not veterinary advice. Replace them with approved standards before using this system for real animal care.
