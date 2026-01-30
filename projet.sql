-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 20 déc. 2023 à 07:34
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `projet`
--

-- --------------------------------------------------------

--
-- Structure de la table `adminn`
--

CREATE TABLE `adminn` (
  `id` int(10) NOT NULL,
  `name` varchar(20) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `adminn`
--

INSERT INTO `adminn` (`id`, `name`, `password`) VALUES
(1, 'admin', '0000'),
(3, 'admin@gmail.com', '0000');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `id` int(10) NOT NULL,
  `nom` varchar(20) NOT NULL,
  `prenom` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id`, `nom`, `prenom`, `email`, `telephone`, `password`) VALUES
(1, 'abdo', 'aafif', 'abdo@gmail.com', '0652680326', '7777'),
(2, 'yassine', 'elabasi', 'yassine@gmail.com', '0699887766', '1111'),
(3, 'test', 'test', 'test@gmail.com', '0716904020', '0000'),
(6, 'test test', 'aafif', 'ooooo@gmail.com', '7777777777', '0000');

-- --------------------------------------------------------

--
-- Structure de la table `film`
--

CREATE TABLE `film` (
  `id` int(11) NOT NULL,
  `titre` varchar(50) NOT NULL,
  `genre` varchar(50) NOT NULL,
  `duree` varchar(10) NOT NULL,
  `datep` date DEFAULT NULL,
  `heurep` varchar(10) DEFAULT NULL,
  `poster` varchar(50) NOT NULL,
  `numtickets` int(10) DEFAULT NULL,
  `prix` int(10) DEFAULT NULL,
  `para` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `film`
--

INSERT INTO `film` (`id`, `titre`, `genre`, `duree`, `datep`, `heurep`, `poster`, `numtickets`, `prix`, `para`) VALUES
(23, 'one piece - RED', 'Action', '2H15', '2023-12-20', '22:00', '1.jpg', 64, 75, 'Luffy et son équipage s’apprêtent à assister à un festival de musique attendu avec impatience. La chanteuse la plus populaire du monde, Uta, va monter sur scène pour la première fois. Celle qui n’est autre que la fille du légendaire pirate Shanks Le Roux va révéler la puissance exceptionnelle de sa voix qui pourrait bien changer le monde…'),
(24, 'Lord of the Rings: The Fellowship of the Ring', 'Aventure', '3H15', '2023-12-19', '22:00', '2.jpg', 10, 60, 'Commençant à une époque de paix relative, la série suit un ensemble de personnages, à la fois familiers et nouveaux, alors qu’ils affrontent la réémergence tant redoutée du mal sur la Terre du Milieu. Des profondeurs les plus sombres des Monts Brumeux, aux forêts majestueuses de la capitale Elfique de Lindon, à l’île royaume à couper le souffle de Númenor, et jusqu’aux confins les plus éloignés du monde, ces royaumes et personnages bâtiront des légendes qui continueront d’exister bien longtemps après leur mort.'),
(25, 'Interstellar', 'Sience-Fiction', '2H49', '2023-12-14', '23:59', 'inter.jpeg', 98, 59, 'Le film raconte les aventures d’un groupe d’explorateurs qui utilisent une faille récemment découverte dans l’espace-temps afin de repousser les limites humaines et partir à la conquête des distances astronomiques dans un voyage interstellaire. '),
(26, 'The Godfather', 'Comédie - Mafia', '2H54 ', '2023-12-15', '12:00', '38-The-Godfather-II.webp', 98, 80, 'En 1945, à New York, les Corleone sont une des cinq familles de la mafia. Don Vito Corleone, \"parrain\" de cette famille, marie sa fille à un bookmaker. Sollozzo, \" parrain \" de la famille Tattaglia, propose à Don Vito une association dans le trafic de drogue, mais celui-ci refuse. Sonny, un de ses fils, y est quant à lui favorable.'),
(27, 'The Boy : La Malédiction de Brahms', 'Horreur', '2H30', '2023-12-20', '20:30', 'images (1).jpeg', 70, 60, 'Recherchant un environnement calme pour leur fils et ignorant tout de son funeste passé'),
(28, 'Spider Man 3', 'Fantastique', '2H55', '2023-12-21', '23:59', 'spi.jpg', 102, 60, 'Peter Parker a enfin réussi à concilier son amour pour Mary-Jane et ses devoirs de super-héros. Mais l\'horizon s\'obscurcit. La brutale mutation de son costume, qui devient noir, décuple ses pouvoirs et transforme également sa personnalité pour laisser ressortir l\'aspect sombre et vengeur que Peter s\'efforce de contrôler.'),
(29, 'Casablanca', 'Dramatique', '2H45 ', '2023-12-20', '19:30', '17-Casablanca.webp', 80, 59, 'Dans son night-club marocain, le cynique Rick Blaine ferme les yeux sur la misère de la Seconde Guerre mondiale jusqu’à ce que son ancienne amante, Ilsa Lund, entre dans la pièce, forçant Rick à choisir entre vivre avec la femme qu’il aime et devenir le héros dont elle a besoin ...'),
(30, 'Alien', 'Sience-Fiction', '2H30', '2023-12-20', '20:26', '34-Alien.webp', 60, 60, 'Le vaisseau commercial Nostromo et son équipage, sept hommes et femmes, rentrent sur Terre avec une importante cargaison de minerai. Mais lors d\'un arrêt forcé sur une planète déserte, l\'officier Kane se fait agresser par une forme de vie inconnue, une arachnide qui étouffe son visage. Après que le docteur de bord lui retire le spécimen, l\'équipage retrouve le sourire et dîne ensemble. Jusqu\'à ce que Kane, pris de convulsions, voit son abdomen perforé par un corps étranger vivant, qui s\'échappe dans les couloirs du vaisseau...'),
(31, 'Monster House', 'Fantastique', '2H45', '2023-12-19', '22:30', 'images.jpeg', 19, 60, 'D.J. Walters, un petit garçon de 12 ans est doté d\'une imagination débordante. C\'est pourquoi personne ne le prend au sérieux lorsqu\'il fait part de ses craintes au sujet de son horrible voisin qui terrorise tous les enfants du quartier. Il est en effet persuadé que celui-ci est responsable de la disparition mystérieuse de sa femme. Il a également remarqué d\'autres phénomènes inquiétants se déroulant dans la maison de ce dernier. Ce que personne ne sait, c\'est que D.J. n\'invente rien et que cela va empirer.'),
(32, 'Gladiator', 'Action - Historique', '3H09', '2023-12-20', '22:30', '40-Gladiator.webp', 50, 62, 'Le général romain Maximus est le plus fidèle soutien de l\'empereur Marc Aurèle, qu\'il a conduit de victoire en victoire avec une bravoure et un dévouement exemplaires. Jaloux du prestige de Maximus, et plus encore de l\'amour que lui voue l\'empereur, le fils de MarcAurèle, Commode, s\'arroge brutalement le pouvoir, puis ordonne l\'arrestation du général et son exécution. Maximus échappe à ses assassins mais ne peut empêcher le massacre de sa famille. Capturé par un marchand d\'esclaves, il devient gladiateur et prépare sa vengeance.'),
(33, 'FRIDAY', 'Comédie', '1H30', '2023-12-22', '20:30', 'affiche-friday-200x267.jpg', 50, 61, 'Les péripéties de Craig et Smokey, deux fainéants de Los Angeles qui passent leurs vendredis après-midi à fumer et à boire.'),
(34, 'Matrix', ' Action, Science Fiction', '2H15', NULL, NULL, '043449_af.jpg-c_310_420_x-f_jpg-q_x-xxyxx.jpg', NULL, NULL, 'Programmeur anonyme dans un service administratif le jour, Thomas Anderson devient Neo la nuit venue. Sous ce pseudonyme, il est l\'un des pirates les plus recherchés du cyber-espace. A cheval entre deux mondes, Neo est assailli par d\'étranges songes et des messages cryptés provenant d\'un certain Morpheus. Celui-ci l\'exhorte à aller au-delà des apparences et à trouver la réponse à la question qui hante constamment ses pensées : qu\'est-ce que la Matrice ? Nul ne le sait, et aucun homme n\'est encore parvenu à en percer les defenses. Mais Morpheus est persuadé que Neo est l\'Elu, le libérateur mythique de l\'humanité annoncé selon la prophétie. Ensemble, ils se lancent dans une lutte sans retour contre la Matrice et ses terribles agents..'),
(35, 'THE DARK KNIGHT', 'Action, Thriller', '2H32', '2023-12-21', '22:00', '8bd32c6d0d37dd70d19476b6d68ad500_500x749.webp', 60, 59, 'Dans ce nouveau volet, Batman augmente les mises dans sa guerre contre le crime. Avec l\'appui du lieutenant de police Jim Gordon et du procureur de Gotham, Harvey Dent, Batman vise à éradiquer le crime organisé qui pullule dans la ville. Leur association est très efficace mais elle sera bientôt bouleversée par le chaos déclenché par un criminel extraordinaire que les citoyens de Gotham connaissent sous le nom de Joker.'),
(36, 'AQUAMAN ET LE ROYAUME PERDU', 'Action, Aventure, Fantastique', '2H00', NULL, NULL, '3331945.jpg-c_310_420_x-f_jpg-q_x-xxyxx.jpg', NULL, NULL, 'Black Manta, toujours hanté par le désir de venger son père, est maintenant plus puissant que jamais avec le légendaire Trident Noir entre ses mains. Pour l’anéantir, Aquaman doit s’associer à son frère Orm ancien roi d’Atlantide et actuellement emprisonné. Ensemble, ils devront surmonter leurs différences pour protéger leur royaume et sauver le monde d’une destruction irréversible.'),
(37, 'john wick', 'Action, Thriller', '1H41', NULL, NULL, '255061.webp', NULL, NULL, 'Depuis la mort de sa femme bien-aimée, John Wick passe ses journées à retaper sa Ford Mustang de 1969, avec pour seule compagnie sa chienne Daisy. Il mène une vie sans histoire, jusqu’à ce qu’un malfrat sadique nommé Iosef Tarasof remarque sa voiture. John refuse de la lui vendre. Iosef n’acceptant pas qu’on lui résiste, s’introduit chez John avec deux complices pour voler la Mustang, et tuer sauvagement Daisy… John remonte la piste de Iosef jusqu’à New York. Un ancien contact, Aurelio, lui apprend que le malfrat est le fils unique d’un grand patron de la pègre, Viggo Tarasof. La rumeur se répand rapidement dans le milieu : le légendaire tueur cherche Iosef. Viggo met à prix la tête de John : quiconque l’abattra touchera une énorme récompense. John a désormais tous les assassins de New York aux trousses.'),
(38, 'Pirates des Caraïbes', ' Aventure, Action, Fantastique', '2H31', '2023-12-22', '20:30', '18604499.jpg-c_310_420_x-f_jpg-q_x-xxyxx.jpg', 0, 85, 'Dans ce nouvel opus de l\'aventure Pirates des Caraïbes, le toujours aussi excentrique pirate Jack Sparrow est confronté subitement à son passé. Treize ans auparavant, Jack signait un pacte avec Davey Jones, le maître des sept mers, dont l\'esprit maléfique n\'a d\'égal que son apparence tentaculaire. En échange de son âme, ce dernier lui promettait le commandement du mythique Black Pearl... Aujourd\'hui, Jones vient donc récupérer sa dette. Mais donner son âme à Jones est sans issue, il n\'y a pas de rédemption possible, c\'est devenir comme tous les membres de son équipage maudit, un fantôme au physique aussi repoussant que terrifiant. Pour éviter ce sort funeste auquel Jack ne tient pas vraiment, il n\'a qu\'une solution : retrouver le coffre maudit de Jones où sont cachés les âmes emprisonnées...'),
(39, 'jujutsu kaisen', ' Animation, Action, Drame, Fantastique', '1H45', '2023-12-21', '20:30', 'téléchargement (3).jpeg', 60, 90, 'Lorsqu’il était enfant, Yuta Okkotsu a vu son amie Rika Orimoto perdre la vie dans un terrible accident. Depuis, Rika vient hanter Yuta qui a même souhaité sa propre mort après avoir souffert des années de cette malédiction. Jusqu’au jour où le plus puissant des exorcistes, Satoru Gojo, l’accueille dans l’école d’exorcisme de Tokyo. Tandis que Yuta trouve enfin un nouveau sens à sa vie, une menace plane sur le monde. En effet, quelqu’un projette de déchaîner un millier de malédictions sur Shinjuku et Kyoto pour exterminer tous les non-exorcistes…');

-- --------------------------------------------------------

--
-- Structure de la table `payment`
--

CREATE TABLE `payment` (
  `id` int(10) NOT NULL,
  `name` varchar(30) NOT NULL,
  `number` varchar(50) NOT NULL,
  `exp` varchar(20) NOT NULL,
  `cvv` varchar(20) NOT NULL,
  `client_id` int(10) NOT NULL,
  `ticketcode` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `payment`
--

INSERT INTO `payment` (`id`, `name`, `number`, `exp`, `cvv`, `client_id`, `ticketcode`) VALUES
(1, 'abdo', '11111111', '23/08', '545', 1, '657b86bed457a'),
(2, 'abdo', '22222', '20/05', '555', 1, '657b8a56dad57'),
(3, 'abdo', '8888', '888', '8888', 1, '657b8b3f6f2b5'),
(4, '8888', '888', '888', '888', 1, '657b8ca9e5c3a'),
(5, '88', '88', '88', '88', 1, '657b8ce2abbd6'),
(6, 'abdo', 'test', 'test', 'test', 1, '657b90f4747c4'),
(7, 'abdo', 'testtt', 'testtt', 'testtttttttttttt', 1, '657b9135b698d'),
(8, 'teeee', 'teeee', 'teeeeet', 'teeeeee', 1, '657b916950edc'),
(9, 'abdo', 'abdo', 'abdo', 'abdo', 1, '657b92a84edc6'),
(10, 'ert', 'ert', 'ert', 'ert', 1, '657b9355d4e43'),
(11, '888', '888', '888', '88', 1, '657b939e2b5b1'),
(12, '999', '999', '999', '999', 1, '657b93b021a98'),
(13, 'abdelilah', '99999999', '52/94', '569', 1, '657b93f0b08d0'),
(14, 'hamza', '78456999', '20/10', '845', 1, '657b943925525'),
(15, 'test', '9595959', '03/05', '888', 3, '657c2e5b04953'),
(16, 'abdo', '77889889', '89/85', '888', 1, '657cdabf006f6'),
(17, '75', '77', '99', '88', 1, '657cdc3023680'),
(18, '0652680326', '4785521695', '12/10', '549', 1, '657f09a149e95'),
(19, '1', '1', '1', '1', 1, '657f0a104ca35'),
(20, '0', '0', '0', '0', 1, '657f0a5bc632e'),
(21, 'rrrrrrr', '7777777', '2155', '777', 1, '65814b4c59c4b'),
(22, 'ahmed', '7778885469', '12/05', '789', 1, '658238e5e104d');

-- --------------------------------------------------------

--
-- Structure de la table `ticket`
--

CREATE TABLE `ticket` (
  `id` int(10) NOT NULL,
  `film_id` int(10) NOT NULL,
  `client_id` int(10) NOT NULL,
  `date` date NOT NULL,
  `heure` varchar(30) NOT NULL,
  `prix` int(10) NOT NULL,
  `ticketcode` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `ticket`
--

INSERT INTO `ticket` (`id`, `film_id`, `client_id`, `date`, `heure`, `prix`, `ticketcode`) VALUES
(6, 24, 1, '2023-12-15', '22:30', 96, '657b80c6bc322'),
(7, 25, 1, '2023-12-14', '23:59', 59, '657b86bed457a'),
(8, 23, 1, '2023-12-20', '22:00', 75, '657b8a56dad57'),
(9, 23, 1, '2023-12-20', '22:00', 75, '657b8b3f6f2b5'),
(10, 23, 1, '2023-12-20', '22:00', 75, '657b8ca9e5c3a'),
(11, 23, 1, '2023-12-20', '22:00', 75, '657b8ce2abbd6'),
(12, 23, 1, '2023-12-20', '22:00', 75, '657b90f4747c4'),
(13, 28, 1, '2023-12-20', '23:55', 90, '657b9135b698d'),
(14, 28, 1, '2023-12-20', '23:55', 90, '657b916950edc'),
(15, 28, 1, '2023-12-20', '23:55', 90, '657b92a84edc6'),
(16, 28, 1, '2023-12-20', '23:55', 90, '657b9355d4e43'),
(17, 28, 1, '2023-12-20', '23:55', 90, '657b939e2b5b1'),
(18, 28, 1, '2023-12-20', '23:55', 90, '657b93b021a98'),
(19, 26, 1, '2023-12-15', '12:00', 80, '657b93f0b08d0'),
(20, 27, 1, '2023-12-19', '22:53', 59, '657b943925525'),
(21, 26, 3, '2023-12-15', '12:00', 80, '657c2e5b04953'),
(22, 23, 1, '2023-12-20', '22:00', 75, '657cdabf006f6'),
(23, 27, 1, '2023-12-19', '22:53', 59, '657cdc3023680'),
(24, 24, 1, '2023-12-17', '23:59', 60, '657f09a149e95'),
(25, 29, 1, '2023-12-18', '23:59', 60, '657f0a104ca35'),
(26, 29, 1, '2023-12-18', '23:59', 60, '657f0a5bc632e'),
(27, 31, 1, '2023-12-19', '22:30', 60, '65814b4c59c4b'),
(28, 38, 1, '2023-12-22', '20:30', 85, '658238e5e104d');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `adminn`
--
ALTER TABLE `adminn`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `film`
--
ALTER TABLE `film`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `ticket`
--
ALTER TABLE `ticket`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `adminn`
--
ALTER TABLE `adminn`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `client`
--
ALTER TABLE `client`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `film`
--
ALTER TABLE `film`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT pour la table `payment`
--
ALTER TABLE `payment`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT pour la table `ticket`
--
ALTER TABLE `ticket`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
