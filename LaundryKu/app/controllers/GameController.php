<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'customer_puzzle_claim') {
    verify_csrf();
    $phone = preg_replace('/[^0-9+]/', '', trim((string)($_POST['phone'] ?? '')));
    $board = json_decode((string)($_POST['board'] ?? '[]'), true);
    $moves = json_decode((string)($_POST['move_history'] ?? '[]'), true);
    $state = $_SESSION['laundry_puzzle'] ?? null;
    $size = (int)($state['size'] ?? 3);
    $tileCount = $size * $size;
    $validBoard = is_array($board) && in_array($size, [3,4], true) && count($board) === $tileCount && array_values($board) === range(0, $tileCount - 1);
    $validState = is_array($state) && !empty($state['token']) && hash_equals((string)$state['token'], (string)($_POST['puzzle_token'] ?? ''));
    $inversions = static function(array $items): int { $n=0; for($i=0;$i<count($items);$i++){for($j=$i+1;$j<count($items);$j++){if($items[$i]!==0 && $items[$j]!==0 && $items[$i]>$items[$j]) $n++;}} return $n; };
    $parity = static function(array $items, int $width) use ($inversions): int { $inv=$inversions($items); if($width%2===1) return $inv%2; $blankRowFromBottom=$width-(int)floor(array_search(0,$items,true)/$width); return ($inv+$blankRowFromBottom)%2; };
    $replayed = is_array($state['initial'] ?? null) ? array_values($state['initial']) : [];
    $validMoves = is_array($moves) && count($moves) <= 5000 && count($moves) > 0;
    if ($validMoves && count($replayed) === $tileCount) {
        foreach ($moves as $position) {
            if (!is_int($position) || $position < 0 || $position >= $tileCount) { $validMoves=false; break; }
            $empty=array_search(0,$replayed,true);
            $row=(int)floor($position/$size); $col=$position%$size;
            $emptyRow=(int)floor($empty/$size); $emptyCol=$empty%$size;
            if (abs($row-$emptyRow)+abs($col-$emptyCol)!==1) { $validMoves=false; break; }
            [$replayed[$position],$replayed[$empty]]=[$replayed[$empty],$replayed[$position]];
        }
    } else { $validMoves=false; }
    $reachable = $validBoard && $validState && $validMoves && $replayed === $board && $board === array_merge(range(1,$tileCount-1),[0]) && $parity($board,$size) === $parity($state['initial'],$size);
    if (!preg_match('/^\\+?[0-9]{8,15}$/', $phone) || !$reachable) {
        flash('error', 'Puzzle belum terselesaikan atau sesi permainan tidak valid. Silakan mulai ulang.');
        unset($_SESSION['laundry_puzzle']);
        redirect('index.php?page=puzzle');
    }
    try {
        $pdo->beginTransaction();
        $check=$pdo->prepare("SELECT id FROM customer_game_plays WHERE customer_phone=? AND game_type='puzzle' AND played_on=CURDATE() LIMIT 1 FOR UPDATE");
        $check->execute([$phone]);
        if($check->fetch()) throw new RuntimeException('Kesempatan Puzzle hari ini sudah digunakan oleh nomor HP tersebut.');
        $q=$pdo->query("SELECT id,title,discount_type,discount_value,weight FROM game_prizes WHERE game_type='puzzle' AND active=1 AND weight>0 ORDER BY id");
        $prizes=$q->fetchAll();
        if(!$prizes) throw new RuntimeException('Hadiah Puzzle belum tersedia. Silakan hubungi admin.');
        $total=array_sum(array_map(static fn($x)=>(int)$x['weight'],$prizes));
        $ticket=random_int(1,$total); $selected=null;
        foreach($prizes as $prize){$ticket-=(int)$prize['weight'];if($ticket<=0){$selected=$prize;break;}}
        $selected=$selected ?: $prizes[array_key_last($prizes)];
        $code='LK'.strtoupper(bin2hex(random_bytes(4)));
        $ins=$pdo->prepare("INSERT INTO customer_game_plays(customer_phone,game_type,prize_id,prize_title,played_on,created_at) VALUES(?,'puzzle',?,?,CURDATE(),NOW())");
        $ins->execute([$phone,$selected['id'],$selected['title']]); $playId=(int)$pdo->lastInsertId();
        $v=$pdo->prepare("INSERT INTO game_vouchers(game_play_id,code,customer_phone,discount_type,discount_value,status,created_at) VALUES(?,?,?,?,?,'aktif',NOW())");
        $v->execute([$playId,$code,$phone,$selected['discount_type'],$selected['discount_value']]);
        $pdo->commit(); unset($_SESSION['laundry_puzzle']);
        $_SESSION['game_result']=['game_type'=>'puzzle','prize'=>$selected['title'],'code'=>$code,'discount_type'=>$selected['discount_type'],'discount_value'=>$selected['discount_value'],'phone'=>$phone];
        redirect('index.php?page=puzzle');
    } catch(Throwable $e) {
        if($pdo->inTransaction()) $pdo->rollBack();
        flash('error',$e instanceof RuntimeException?$e->getMessage():'Puzzle gagal diproses. Silakan coba kembali.');
        redirect('index.php?page=puzzle');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'customer_game_play') {
    verify_csrf();
    $phone = preg_replace('/[^0-9+]/', '', trim((string)($_POST['phone'] ?? '')));
    $gameType = (string)($_POST['game_type'] ?? '');
    if (!preg_match('/^\+?[0-9]{8,15}$/', $phone) || !in_array($gameType, ['spin', 'scratch'], true)) {
        flash('error', 'Nomor HP atau jenis permainan tidak valid.');
        redirect('index.php?page=games_customer');
    }

    try {
        $pdo->beginTransaction();
        $check = $pdo->prepare('SELECT id FROM customer_game_plays WHERE customer_phone=? AND game_type=? AND played_on=CURDATE() LIMIT 1 FOR UPDATE');
        $check->execute([$phone, $gameType]);
        if ($check->fetch()) {
            $pdo->rollBack();
            flash('error', 'Nomor HP ini sudah menggunakan kesempatan ' . ($gameType === 'spin' ? 'Spin Wheel' : 'Scratch Card') . ' hari ini.');
            redirect('index.php?page=games_customer');
        }

        $prizeQuery = $pdo->prepare('SELECT id,title,discount_type,discount_value,weight FROM game_prizes WHERE game_type=? AND active=1 AND weight>0 ORDER BY id');
        $prizeQuery->execute([$gameType]);
        $prizes = $prizeQuery->fetchAll();
        if (!$prizes) {
            throw new RuntimeException('Hadiah untuk permainan ini belum tersedia. Silakan hubungi admin.');
        }
        $totalWeight = array_sum(array_map(static fn($p) => (int)$p['weight'], $prizes));
        $ticket = random_int(1, max(1, $totalWeight));
        $selected = null;
        foreach ($prizes as $prize) {
            $ticket -= (int)$prize['weight'];
            if ($ticket <= 0) { $selected = $prize; break; }
        }
        if (!$selected) $selected = $prizes[array_key_last($prizes)];

        $voucherCode = 'LK' . strtoupper(bin2hex(random_bytes(4)));
        $insertPlay = $pdo->prepare('INSERT INTO customer_game_plays(customer_phone,game_type,prize_id,prize_title,played_on,created_at) VALUES(?,?,?,?,CURDATE(),NOW())');
        $insertPlay->execute([$phone, $gameType, $selected['id'], $selected['title']]);
        $playId = (int)$pdo->lastInsertId();
        $insertVoucher = $pdo->prepare('INSERT INTO game_vouchers(game_play_id,code,customer_phone,discount_type,discount_value,status,created_at) VALUES(?,?,?,?,?,\'aktif\',NOW())');
        $insertVoucher->execute([$playId, $voucherCode, $phone, $selected['discount_type'], $selected['discount_value']]);
        $pdo->commit();

        $_SESSION['game_result'] = [
            'game_type' => $gameType,
            'prize' => $selected['title'],
            'code' => $voucherCode,
            'discount_type' => $selected['discount_type'],
            'discount_value' => $selected['discount_value'],
            'phone' => $phone
        ];
        redirect('index.php?page=games_customer');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        flash('error', $e instanceof RuntimeException ? $e->getMessage() : 'Permainan gagal diproses. Silakan coba kembali.');
        redirect('index.php?page=games_customer');
    }
}
