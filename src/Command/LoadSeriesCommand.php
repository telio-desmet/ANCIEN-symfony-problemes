<?php

namespace App\Command;

use App\Entity\Serie;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:load-series',
    description: 'Charge des exemples de séries dans la base de données',
)]
class LoadSeriesCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $series = [
            [
                'nom' => 'Breaking Bad',
                'synopsis' => 'Un professeur de chimie atteint d\'un cancer se lance dans la fabrication de méthamphétamine pour assurer l\'avenir financier de sa famille.',
                'nombreSaisons' => 5,
                'note' => '9.5',
                'affiche' => 'https://image.tmdb.org/t/p/w500/ggFHVNu6YYI5L9pCfOacjizRGt.jpg',
                'categorie' => 'Drame'
            ],
            [
                'nom' => 'Stranger Things',
                'synopsis' => 'Dans les années 80, dans une petite ville de l\'Indiana, un jeune garçon disparaît mystérieusement. Ses amis, sa famille et la police locale se lancent à sa recherche.',
                'nombreSaisons' => 4,
                'note' => '8.7',
                'affiche' => 'https://image.tmdb.org/t/p/w500/x2LSRK2Cm7MZhjluni1msVJ3wDF.jpg',
                'categorie' => 'Science-Fiction'
            ],
            [
                'nom' => 'The Witcher',
                'synopsis' => 'Geralt de Riv, un chasseur de monstres solitaire, se bat pour trouver sa place dans un monde où les humains sont souvent plus vicieux que les bêtes.',
                'nombreSaisons' => 3,
                'note' => '8.0',
                'affiche' => 'https://image.tmdb.org/t/p/w500/7vjaCdMw15FEbXyLQTVa04URsPm.jpg',
                'categorie' => 'Fantasy'
            ],
            [
                'nom' => 'Game of Thrones',
                'synopsis' => 'Neuf familles nobles rivalisent pour le contrôle des terres mythiques de Westeros, tandis qu\'un ancien ennemi revient après des milliers d\'années de dormance.',
                'nombreSaisons' => 8,
                'note' => '9.2',
                'affiche' => 'https://image.tmdb.org/t/p/w500/1XS1oqL89opfnbLl8WnZY1O1uJx.jpg',
                'categorie' => 'Fantasy'
            ],
            [
                'nom' => 'The Mandalorian',
                'synopsis' => 'Un chasseur de primes mandalorien solitaire opère dans les confins de la galaxie, loin de l\'autorité de la Nouvelle République.',
                'nombreSaisons' => 3,
                'note' => '8.7',
                'affiche' => 'https://image.tmdb.org/t/p/w500/eU1i6eHXlzMOlEq0ku1Rzq7Y4wA.jpg',
                'categorie' => 'Science-Fiction'
            ],
            [
                'nom' => 'The Crown',
                'synopsis' => 'Suite aux événements politiques du XXe siècle, cette série retrace la vie de la reine Elizabeth II et les événements qui ont façonné la seconde moitié du XXe siècle.',
                'nombreSaisons' => 6,
                'note' => '8.6',
                'affiche' => 'https://image.tmdb.org/t/p/w500/1M876KPjulVwppEpldhdc8V4o68.jpg',
                'categorie' => 'Historique'
            ],
            [
                'nom' => 'Wednesday',
                'synopsis' => 'Wednesday Addams enquête sur une vague de meurtres terrorisant sa nouvelle école tout en maîtrisant ses pouvoirs psychiques émergents.',
                'nombreSaisons' => 1,
                'note' => '8.1',
                'affiche' => 'https://image.tmdb.org/t/p/w500/9PFonBhy4cQy7Jz20NpMygczOkv.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Peaky Blinders',
                'synopsis' => 'Une famille de gangsters basée à Birmingham en Angleterre, peu après la Première Guerre mondiale, dans les années 1920.',
                'nombreSaisons' => 6,
                'note' => '8.8',
                'affiche' => 'https://image.tmdb.org/t/p/w500/vUUqzWa2LnHIVqkaKVlVGkVcZIW.jpg',
                'categorie' => 'Crime'
            ],
            [
                'nom' => 'The Last of Us',
                'synopsis' => 'Vingt ans après la destruction de la civilisation moderne par un champignon, Joel doit faire sortir Ellie d\'une zone de quarantaine oppressive.',
                'nombreSaisons' => 1,
                'note' => '8.8',
                'affiche' => 'https://image.tmdb.org/t/p/w500/uKvVjHNqB5VmOrdxqAt2F7J78ED.jpg',
                'categorie' => 'Drame'
            ],
            [
                'nom' => 'Dark',
                'synopsis' => 'Une histoire de famille sombre qui se déroule dans une petite ville allemande, où des enfants disparaissent mystérieusement.',
                'nombreSaisons' => 3,
                'note' => '8.7',
                'affiche' => 'https://image.tmdb.org/t/p/w500/56v2KjBlU4XaOv9rVYEQypROD7P.jpg',
                'categorie' => 'Thriller'
            ],
            [
                'nom' => 'Money Heist',
                'synopsis' => 'Un groupe de voleurs prend des otages dans la Maison royale de la Monnaie d\'Espagne pour réaliser le plus grand braquage de l\'histoire.',
                'nombreSaisons' => 5,
                'note' => '8.2',
                'affiche' => 'https://image.tmdb.org/t/p/w500/reEMJA1uzscCbkpeRJeTT2bjqUp.jpg',
                'categorie' => 'Crime'
            ],
            [
                'nom' => 'The Office',
                'synopsis' => 'Un regard comique sur les vies quotidiennes d\'employés de bureau dans la succursale de Scranton, Pennsylvania de la société Dunder Mifflin Paper Company.',
                'nombreSaisons' => 9,
                'note' => '9.0',
                'affiche' => 'https://image.tmdb.org/t/p/w500/7DJKHzAi83BmQrWLrYYOqcoKfhR.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Black Mirror',
                'synopsis' => 'Une anthologie d\'histoires explorant les conséquences sombres de la technologie sur la société moderne.',
                'nombreSaisons' => 6,
                'note' => '8.8',
                'affiche' => 'https://image.tmdb.org/t/p/w500/5UaYsGZOFhjFDwQh6GuLjjA1WlF.jpg',
                'categorie' => 'Science-Fiction'
            ],
            [
                'nom' => 'The Walking Dead',
                'synopsis' => 'Dans un monde post-apocalyptique infesté de zombies, un groupe de survivants lutte pour leur vie.',
                'nombreSaisons' => 11,
                'note' => '8.1',
                'affiche' => 'https://image.tmdb.org/t/p/w500/rqeYMLryjcawh2JeRpCVUDXYM5b.jpg',
                'categorie' => 'Drame'
            ],
            [
                'nom' => 'Friends',
                'synopsis' => 'Les aventures de six amis vivant à New York, naviguant entre amitié, amour et carrière.',
                'nombreSaisons' => 10,
                'note' => '8.9',
                'affiche' => 'https://image.tmdb.org/t/p/w500/f496cm9enuEsZkSPzCwnTESEK5s.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Narcos',
                'synopsis' => 'L\'ascension et la chute de Pablo Escobar, le baron de la drogue colombien, et la guerre contre la drogue.',
                'nombreSaisons' => 3,
                'note' => '8.8',
                'affiche' => 'https://image.tmdb.org/t/p/w500/rTmal9fI3ekx6Yv6huo0ZWYRmnn.jpg',
                'categorie' => 'Crime'
            ],
            [
                'nom' => 'Sherlock',
                'synopsis' => 'Le détective Sherlock Holmes résout des énigmes complexes avec l\'aide de son ami le Dr. Watson.',
                'nombreSaisons' => 4,
                'note' => '9.1',
                'affiche' => 'https://image.tmdb.org/t/p/w500/7WTsnHkbA0FaG6M2FwP8qZ2bnp3.jpg',
                'categorie' => 'Thriller'
            ],
            [
                'nom' => 'Vikings',
                'synopsis' => 'L\'histoire de Ragnar Lothbrok, un guerrier viking légendaire, et de ses conquêtes.',
                'nombreSaisons' => 6,
                'note' => '8.5',
                'affiche' => 'https://image.tmdb.org/t/p/w500/bQLrHIRNEkE3PdIWQrZHynQZazu.jpg',
                'categorie' => 'Historique'
            ],
            [
                'nom' => 'Westworld',
                'synopsis' => 'Dans un parc d\'attractions futuriste où les robots sont programmés pour servir les humains, une révolte se prépare.',
                'nombreSaisons' => 4,
                'note' => '8.6',
                'affiche' => 'https://image.tmdb.org/t/p/w500/8MfgyFHf7XEboZJPZXCIDqqiz6e.jpg',
                'categorie' => 'Science-Fiction'
            ],
            [
                'nom' => 'The Big Bang Theory',
                'synopsis' => 'Les vies de quatre amis scientifiques et de leur voisin, un acteur raté.',
                'nombreSaisons' => 12,
                'note' => '8.1',
                'affiche' => 'https://image.tmdb.org/t/p/w500/ooBGRQBdbGzBxAVfExiO8r7kloA.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Prison Break',
                'synopsis' => 'Un homme innocent emprisonné conspire avec son frère pour s\'évader et prouver son innocence.',
                'nombreSaisons' => 5,
                'note' => '8.3',
                'affiche' => 'https://image.tmdb.org/t/p/w500/5E3y6O6VGgXJsrz7bY7c0a8jJEZ.jpg',
                'categorie' => 'Thriller'
            ],
            [
                'nom' => 'House of Cards',
                'synopsis' => 'Un politicien ambitieux manipule le système pour atteindre la présidence des États-Unis.',
                'nombreSaisons' => 6,
                'note' => '8.6',
                'affiche' => 'https://image.tmdb.org/t/p/w500/wwd9H6oXvE0rXTZQPNPs3IyzLXB.jpg',
                'categorie' => 'Drame'
            ],
            // Nouvelles séries ajoutées pour atteindre au moins 50
            [
                'nom' => 'The Sopranos',
                'synopsis' => 'Tony Soprano, un chef de la mafia, lutte contre ses problèmes personnels tout en gérant son empire criminel.',
                'nombreSaisons' => 6,
                'note' => '9.2',
                'affiche' => 'https://image.tmdb.org/t/p/w500/rIKWZBXm3rjoHPvqBHHeEH25iyz.jpg',
                'categorie' => 'Drame'
            ],
            [
                'nom' => 'True Detective',
                'synopsis' => 'Des détectives enquêtent sur des crimes mystérieux dans la Louisiane rurale.',
                'nombreSaisons' => 3,
                'note' => '8.9',
                'affiche' => 'https://image.tmdb.org/t/p/w500/cuTS7GkYLMK1pkrW2RkXSp5h8v5.jpg',
                'categorie' => 'Crime'
            ],
            [
                'nom' => 'The Wire',
                'synopsis' => 'Une exploration réaliste de la vie urbaine, de la criminalité et des institutions à Baltimore.',
                'nombreSaisons' => 5,
                'note' => '9.3',
                'affiche' => 'https://image.tmdb.org/t/p/w500/4lbclFySvugI51fwsyxBTOm4DqK.jpg',
                'categorie' => 'Drame'
            ],
            [
                'nom' => 'The Simpsons',
                'synopsis' => 'Les aventures satiriques de la famille Simpson dans la ville de Springfield.',
                'nombreSaisons' => 34,
                'note' => '8.7',
                'affiche' => 'https://image.tmdb.org/t/p/w500/2IWouZK4gkgHhJa3oyYuSWfSqbG.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'South Park',
                'synopsis' => 'Des enfants de South Park commentent et parodient la société américaine.',
                'nombreSaisons' => 26,
                'note' => '8.7',
                'affiche' => 'https://image.tmdb.org/t/p/w500/xJlEBehKNYg5GkKKkhh1sP7R2cx.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Rick and Morty',
                'synopsis' => 'Les aventures interdimentionnelles d\'un scientifique fou et de son petit-fils.',
                'nombreSaisons' => 6,
                'note' => '9.1',
                'affiche' => 'https://image.tmdb.org/t/p/w500/8kOWDBK6XlPUzckuHDo3wwVRFwt.jpg',
                'categorie' => 'Science-Fiction'
            ],
            [
                'nom' => 'BoJack Horseman',
                'synopsis' => 'Un cheval anthropomorphe célèbre lutte avec la dépression et l\'addiction.',
                'nombreSaisons' => 6,
                'note' => '8.8',
                'affiche' => 'https://image.tmdb.org/t/p/w500/pB9L0jAnEQLMKgexqCEocEW8TA.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'The Boys',
                'synopsis' => 'Des super-héros corrompus sont surveillés par une équipe déterminée à les arrêter.',
                'nombreSaisons' => 3,
                'note' => '8.7',
                'affiche' => 'https://image.tmdb.org/t/p/w500/stTEycfG9928HYGEISBFaG1ngjM.jpg',
                'categorie' => 'Action'
            ],
            [
                'nom' => 'Succession',
                'synopsis' => 'La famille Roy, propriétaires d\'un empire médiatique, se dispute le pouvoir.',
                'nombreSaisons' => 4,
                'note' => '8.8',
                'affiche' => 'https://image.tmdb.org/t/p/w500/9notKFepkzrZlWxMNXNz3mhzH9H.jpg',
                'categorie' => 'Drame'
            ],
            [
                'nom' => 'Ted Lasso',
                'synopsis' => 'Un entraîneur de football américain optimiste est engagé pour entraîner une équipe anglaise.',
                'nombreSaisons' => 3,
                'note' => '8.8',
                'affiche' => 'https://image.tmdb.org/t/p/w500/hkpQoq0KXwbkQmBt8E9F8oHKPqR.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'The Expanse',
                'synopsis' => 'Dans un futur où l\'humanité a colonisé le système solaire, des tensions politiques éclatent.',
                'nombreSaisons' => 6,
                'note' => '8.5',
                'affiche' => 'https://image.tmdb.org/t/p/w500/sViuxxYnnHJbjT0bfN1xGbNlZIy.jpg',
                'categorie' => 'Science-Fiction'
            ],
            [
                'nom' => 'Chernobyl',
                'synopsis' => 'Le récit de la catastrophe nucléaire de Tchernobyl en 1986.',
                'nombreSaisons' => 1,
                'note' => '9.4',
                'affiche' => 'https://image.tmdb.org/t/p/w500/hlLXt2tOPT6RRnjiUmoxyG1LTFi.jpg',
                'categorie' => 'Historique'
            ],
            [
                'nom' => 'Band of Brothers',
                'synopsis' => 'L\'histoire d\'une compagnie de parachutistes américains pendant la Seconde Guerre mondiale.',
                'nombreSaisons' => 1,
                'note' => '9.4',
                'affiche' => 'https://image.tmdb.org/t/p/w500/zReOJYste8TqLVmKbAhH07bXP8z.jpg',
                'categorie' => 'Historique'
            ],
            [
                'nom' => 'The Pacific',
                'synopsis' => 'Les expériences de Marines américains pendant la guerre du Pacifique.',
                'nombreSaisons' => 1,
                'note' => '8.3',
                'affiche' => 'https://image.tmdb.org/t/p/w500/2aHg7V6x3Xv2x9VgHPKFVfLlLLe.jpg',
                'categorie' => 'Historique'
            ],
            [
                'nom' => 'Fargo',
                'synopsis' => 'Des histoires criminelles inspirées du film, mêlant crime et absurdité.',
                'nombreSaisons' => 5,
                'note' => '8.9',
                'affiche' => 'https://image.tmdb.org/t/p/w500/h9p0ubgxvjeQKBHQTaNy2AFXjmM.jpg',
                'categorie' => 'Crime'
            ],
            [
                'nom' => 'Mindhunter',
                'synopsis' => 'Des agents du FBI développent des profils psychologiques pour attraper des tueurs en série.',
                'nombreSaisons' => 2,
                'note' => '8.6',
                'affiche' => 'https://image.tmdb.org/t/p/w500/fbKE87mojpIgLHSbJtInvzXHCwq.jpg',
                'categorie' => 'Crime'
            ],
            [
                'nom' => 'Ozark',
                'synopsis' => 'Un financier déménage sa famille dans les Ozarks pour blanchir de l\'argent pour un cartel.',
                'nombreSaisons' => 4,
                'note' => '8.4',
                'affiche' => 'https://image.tmdb.org/t/p/w500/m73QMIe6rGb6XhIELXY5uQRMpqM.jpg',
                'categorie' => 'Thriller'
            ],
            [
                'nom' => 'The Haunting of Hill House',
                'synopsis' => 'Quatre frères et sœurs hantés par leur enfance dans une maison mystérieuse.',
                'nombreSaisons' => 1,
                'note' => '8.6',
                'affiche' => 'https://image.tmdb.org/t/p/w500/38PkhBGRQiWrJsooHm2mmuC2dLK.jpg',
                'categorie' => 'Horreur'
            ],
            [
                'nom' => 'American Horror Story',
                'synopsis' => 'Une anthologie d\'histoires d\'horreur saisonnières.',
                'nombreSaisons' => 11,
                'note' => '8.0',
                'affiche' => 'https://image.tmdb.org/t/p/w500/oHqKFMVO4dkvdAYdJGJTwW13kFo.jpg',
                'categorie' => 'Horreur'
            ],
            [
                'nom' => 'The Umbrella Academy',
                'synopsis' => 'Des frères et sœurs aux super-pouvoirs tentent de sauver le monde.',
                'nombreSaisons' => 3,
                'note' => '7.9',
                'affiche' => 'https://image.tmdb.org/t/p/w500/scZlQQYnDVlnpxFTxaIv2g0BWnL.jpg',
                'categorie' => 'Science-Fiction'
            ],
            [
                'nom' => 'Daredevil',
                'synopsis' => 'Un avocat aveugle devient un justicier masqué la nuit.',
                'nombreSaisons' => 3,
                'note' => '8.6',
                'affiche' => 'https://image.tmdb.org/t/p/w500/QWbPaDxiB6LW2AuHfghKBkm5BZ.jpg',
                'categorie' => 'Action'
            ],
            [
                'nom' => 'Jessica Jones',
                'synopsis' => 'Une détective privée dotée de super-force enquête sur des crimes.',
                'nombreSaisons' => 3,
                'note' => '7.9',
                'affiche' => 'https://image.tmdb.org/t/p/w500/lwSqB5hJGQmYk4SsMYQeT49pFyl.jpg',
                'categorie' => 'Action'
            ],
            [
                'nom' => 'Luke Cage',
                'synopsis' => 'Un homme avec une peau impénétrable devient un héros dans Harlem.',
                'nombreSaisons' => 2,
                'note' => '7.3',
                'affiche' => 'https://image.tmdb.org/t/p/w500/6R7oGqlGEFWH4VqW0E0aLCNhlqM.jpg',
                'categorie' => 'Action'
            ],
            [
                'nom' => 'Iron Fist',
                'synopsis' => 'Un milliardaire revient avec des pouvoirs mystiques pour combattre le crime.',
                'nombreSaisons' => 2,
                'note' => '6.4',
                'affiche' => 'https://image.tmdb.org/t/p/w500/nCJZBTm5IfLVMhXQ4fBMBkEW22r.jpg',
                'categorie' => 'Action'
            ],
            [
                'nom' => 'The Punisher',
                'synopsis' => 'Un vétéran de guerre traque les criminels responsables de la mort de sa famille.',
                'nombreSaisons' => 2,
                'note' => '8.5',
                'affiche' => 'https://image.tmdb.org/t/p/w500/tM6xqRKXoloH9UchaJEyyRE9O1w.jpg',
                'categorie' => 'Action'
            ],
            [
                'nom' => 'Defenders',
                'synopsis' => 'Les héros de Marvel s\'unissent pour affronter une menace commune.',
                'nombreSaisons' => 1,
                'note' => '7.2',
                'affiche' => 'https://image.tmdb.org/t/p/w500/pGJAIGqVtdpPvXfCLWbj9rGQb5f.jpg',
                'categorie' => 'Action'
            ],
            [
                'nom' => 'Brooklyn Nine-Nine',
                'synopsis' => 'Les enquêtes comiques d\'un commissariat de police à Brooklyn.',
                'nombreSaisons' => 8,
                'note' => '8.4',
                'affiche' => 'https://image.tmdb.org/t/p/w500/hgRMSOt7a1b8qyQR68vUixJPang.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'How I Met Your Mother',
                'synopsis' => 'Ted raconte à ses enfants comment il a rencontré leur mère.',
                'nombreSaisons' => 9,
                'note' => '8.3',
                'affiche' => 'https://image.tmdb.org/t/p/w500/b34jPzmB0wZy7EjUZoleXOl2RRI.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Modern Family',
                'synopsis' => 'Les vies interconnectées de trois familles modernes.',
                'nombreSaisons' => 11,
                'note' => '8.4',
                'affiche' => 'https://image.tmdb.org/t/p/w500/klL4yhwiU8aF4AuF5dCfJA9sRnS.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'The Good Place',
                'synopsis' => 'Une femme découvre qu\'elle est dans l\'au-delà et tente de s\'améliorer.',
                'nombreSaisons' => 4,
                'note' => '8.2',
                'affiche' => 'https://image.tmdb.org/t/p/w500/qIhsuhoIYR5yTnDta0IL4senbeN.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Parks and Recreation',
                'synopsis' => 'Les employés d\'un bureau des parcs et loisirs dans une petite ville.',
                'nombreSaisons' => 7,
                'note' => '8.6',
                'affiche' => 'https://image.tmdb.org/t/p/w500/dDuzrl9rUIBYieZjqmtbdpH83bS.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Arrested Development',
                'synopsis' => 'Les mésaventures de la riche famille Bluth.',
                'nombreSaisons' => 5,
                'note' => '8.7',
                'affiche' => 'https://image.tmdb.org/t/p/w500/qMzwO952hMWQSCfHkp7IL20s4K7.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Curb Your Enthusiasm',
                'synopsis' => 'Larry David navigue dans des situations sociales embarrassantes.',
                'nombreSaisons' => 12,
                'note' => '8.8',
                'affiche' => 'https://image.tmdb.org/t/p/w500/aezJnbHNbcVNmOQH3J1DqgzlB1k.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Seinfeld',
                'synopsis' => 'Les observations quotidiennes de Jerry Seinfeld et ses amis.',
                'nombreSaisons' => 9,
                'note' => '8.9',
                'affiche' => 'https://image.tmdb.org/t/p/w500/aCw8ONfyz3AhngVQa1E2Ss4KSUQ.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Frasier',
                'synopsis' => 'Un psychiatre célèbre retourne à Seattle après son émission.',
                'nombreSaisons' => 11,
                'note' => '8.0',
                'affiche' => 'https://image.tmdb.org/t/p/w500/gYAb6GCVEFsU9hzMCG5rxaxoIv3.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Cheers',
                'synopsis' => 'Les clients et le personnel d\'un bar de Boston.',
                'nombreSaisons' => 11,
                'note' => '7.8',
                'affiche' => 'https://image.tmdb.org/t/p/w500/hlRRrkBRy7l4VCYEKcLGYZqLqFZ.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Everybody Loves Raymond',
                'synopsis' => 'La vie quotidienne de Ray Barone et sa famille.',
                'nombreSaisons' => 9,
                'note' => '7.3',
                'affiche' => 'https://image.tmdb.org/t/p/w500/oLBfqKbJiBKYsVWfUXUqHfjC2RZ.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Two and a Half Men',
                'synopsis' => 'Un homme divorcé élève son fils avec l\'aide de son frère.',
                'nombreSaisons' => 12,
                'note' => '7.0',
                'affiche' => 'https://image.tmdb.org/t/p/w500/xgfjxyV3g1S68opzuvG6G87muDp.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'The Fresh Prince of Bel-Air',
                'synopsis' => 'Un adolescent de Philadelphie vit avec sa riche tante et son oncle.',
                'nombreSaisons' => 6,
                'note' => '7.9',
                'affiche' => 'https://image.tmdb.org/t/p/w500/3d6tBbClvVjgF6ZYJs5TxAkTVFm.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Full House',
                'synopsis' => 'Un veuf élève ses trois filles avec l\'aide de son beau-frère et son meilleur ami.',
                'nombreSaisons' => 8,
                'note' => '6.7',
                'affiche' => 'https://image.tmdb.org/t/p/w500/75i0oBxL6aRQtEpGWjPaI7cWxIe.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Saved by the Bell',
                'synopsis' => 'Les aventures d\'étudiants au lycée Bayside.',
                'nombreSaisons' => 5,
                'note' => '7.1',
                'affiche' => 'https://image.tmdb.org/t/p/w500/2HJsqmvKvoK6yHmPWwL7qwpjP88.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Home Improvement',
                'synopsis' => 'Un animateur de télévision rénove sa maison tout en élevant ses fils.',
                'nombreSaisons' => 8,
                'note' => '7.2',
                'affiche' => 'https://image.tmdb.org/t/p/w500/wHYNpzRF7hqPxZr1VLx0pBUqmmc.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Family Matters',
                'synopsis' => 'Une famille afro-américaine dans le quartier de Chicago.',
                'nombreSaisons' => 9,
                'note' => '6.6',
                'affiche' => 'https://image.tmdb.org/t/p/w500/pP9RExZUVvhnWqVZBT3SRZ1qJcS.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Step by Step',
                'synopsis' => 'Deux familles se réunissent après le remariage de leurs parents.',
                'nombreSaisons' => 7,
                'note' => '6.5',
                'affiche' => 'https://image.tmdb.org/t/p/w500/slPWpHX5yoSMHPLHK4Rv8qZTZJX.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Boy Meets World',
                'synopsis' => 'Un adolescent navigue dans la vie, l\'amitié et l\'amour.',
                'nombreSaisons' => 7,
                'note' => '8.4',
                'affiche' => 'https://image.tmdb.org/t/p/w500/lRe2M0DTXuAMEcZOTADPXUfMLWF.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Sister, Sister',
                'synopsis' => 'Deux sœurs jumelles séparées à la naissance se retrouvent.',
                'nombreSaisons' => 6,
                'note' => '6.0',
                'affiche' => 'https://image.tmdb.org/t/p/w500/f0bHfb8kXDzDqJfXQQUY51K3rwF.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Smart Guy',
                'synopsis' => 'Un garçon surdoué saute une classe et va au lycée.',
                'nombreSaisons' => 3,
                'note' => '7.4',
                'affiche' => 'https://image.tmdb.org/t/p/w500/cHWHu7bb2dYWJaKztyR2F6e9Fvf.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'The Wonder Years',
                'synopsis' => 'Les souvenirs d\'enfance d\'un homme adulte.',
                'nombreSaisons' => 6,
                'note' => '8.4',
                'affiche' => 'https://image.tmdb.org/t/p/w500/tkaGH8JHBuevHSfPTyiCZzJv3dR.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Growing Pains',
                'synopsis' => 'Un psychiatre élève ses enfants tout en travaillant.',
                'nombreSaisons' => 7,
                'note' => '6.7',
                'affiche' => 'https://image.tmdb.org/t/p/w500/eKyeUFwjc0LhPSp129IHpXniJVR.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Diff\'rent Strokes',
                'synopsis' => 'Deux frères noirs sont adoptés par un homme riche blanc.',
                'nombreSaisons' => 8,
                'note' => '6.6',
                'affiche' => 'https://image.tmdb.org/t/p/w500/r0oGLw9WlqT0BVegJCB1RQgFG4d.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'The Cosby Show',
                'synopsis' => 'Un médecin et sa femme élèvent leurs cinq enfants.',
                'nombreSaisons' => 8,
                'note' => '7.4',
                'affiche' => 'https://image.tmdb.org/t/p/w500/dNwNvKS2pL1vIsC3tD2vFBp7rZm.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'I Love Lucy',
                'synopsis' => 'Les aventures comiques de Lucy et Ricky Ricardo.',
                'nombreSaisons' => 6,
                'note' => '8.5',
                'affiche' => 'https://image.tmdb.org/t/p/w500/4lDKzBsSaMkykwNFHKT3gXSUkCv.jpg',
                'categorie' => 'Comédie'
            ]
        ];

        foreach ($series as $serieData) {
            $serie = new Serie();
            $serie->setNom($serieData['nom']);
            $serie->setSynopsis($serieData['synopsis']);
            $serie->setNombreSaisons($serieData['nombreSaisons']);
            $serie->setNote($serieData['note']);
            $serie->setAffiche($serieData['affiche']);
            $serie->setCategorie($serieData['categorie']);

            $this->entityManager->persist($serie);
        }

        $this->entityManager->flush();

        $io->success(count($series) . ' séries ont été chargées avec succès dans la base de données !');

        return Command::SUCCESS;
    }
}
