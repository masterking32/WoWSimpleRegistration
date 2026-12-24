<?php
/**
 * @author Amin Mahmoudi (MasterkinG)
 * @copyright    Copyright (c) 2019 - 2027, MasterkinG32. (https://masterking32.com)
 * @link    https://masterking32.com
 **/

if (!defined('app_path')) {
    http_response_code(404);
    exit;
}
if (!$rows) {
    echo '<p class="wsr-empty">' . h(lang(in_array('rank', $columns, true) ? 'no_rankings' : 'online_players_msg2')) . '</p>';
    return;
}
?>
<div class="wsr-table" tabindex="0" role="region" aria-label="<?= h($title) ?>">
    <table class="table table-striped" aria-label="<?= h($title) ?>">
        <thead>
        <tr>
            <?php foreach ($columns as $column): ?>
                <th scope="col"><?php elang($column); ?></th>
            <?php endforeach; ?>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $rank => $row): ?>
            <tr>
                <?php foreach ($columns as $column): ?>
                    <?php if ($column === 'name'): ?>
                        <th scope="row"><bdi><?= h($row['name']) ?></bdi></th>
                    <?php elseif ($column === 'race' || $column === 'class'):
                        $icon = (int) $row[$column] . ($column === 'race' ? '-' . (int) $row['gender'] : '');
                        $iconPath = "/images/$column/$icon.gif";
                        $playerIcons[$iconPath] ??= is_file($imageRoot . $iconPath);
                        ?>
                        <td>
                            <?php if ($playerIcons[$iconPath]): ?>
                                <img src="<?= h($imageBase . $iconPath) ?>" loading="lazy"
                                     alt="<?= h(lang($column) . ' ' . (int) $row[$column]) ?>">
                            <?php else: ?>
                                <bdi><?= (int) $row[$column] ?></bdi>
                            <?php endif; ?>
                        </td>
                    <?php elseif ($column === 'gold'): ?>
                        <td><?= intdiv((int) $row['money'], 10000) ?> <img src="<?= h($imageBase) ?>/images/goldcoin.png" loading="lazy" alt=""></td>
                    <?php else: ?>
                        <td><bdi><?= h(match ($column) {
                            'rank' => $rank + 1,
                            'play_time' => get_human_time_from_sec((int) $row['totaltime']),
                            'kills' => $row['totalKills'],
                            'honor_level' => $row['honorLevel'],
                            'honor_points' => $row['honor'] ?? $row['totalHonorPoints'] ?? 0,
                            'arena_points' => $row['arenaPoints'],
                            'captain_name' => $row['captainName'] ?? '-',
                            default => $row[$column],
                        }) ?></bdi></td>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
