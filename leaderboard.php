<?php
session_start();

// Database connection
require_once 'config_filebased.php';

// Get top 50 scores ordered by percentage DESC, then time_taken ASC
$result = getLeaderboardFile(50);

// Get user's best score if they recently took quiz
$user_best_score = null;
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $user_best_score = getUserBestScoreFile($username);
}

// Get statistics
$stats = getLeaderboardStatsFile();

// Get current quiz taker
$currentTaker = getCurrentQuizTaker();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - Cybersecurity Quiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .leaderboard-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        .leaderboard-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .trophy-gold {
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .trophy-silver {
            background: linear-gradient(45deg, #C0C0C0, #808080);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .trophy-bronze {
            background: linear-gradient(45deg, #CD7F32, #8B4513);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .rank-normal {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .leaderboard-row {
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        .leaderboard-row:hover {
            background-color: #f8f9ff;
            transform: translateX(5px);
            border-left-color: #667eea;
        }
        .grade-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .grade-excellent { background: linear-gradient(45deg, #28a745, #20c997); color: white; }
        .grade-verygood { background: linear-gradient(45deg, #007bff, #6610f2); color: white; }
        .grade-good { background: linear-gradient(45deg, #17a2b8, #138496); color: white; }
        .grade-fair { background: linear-gradient(45deg, #ffc107, #e0a800); color: white; }
        .grade-poor { background: linear-gradient(45deg, #dc3545, #c82333); color: white; }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
        }
        .btn-home {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            color: white;
        }
        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .search-box {
            border-radius: 50px;
            border: 2px solid #e9ecef;
            padding: 10px 20px;
            transition: all 0.3s ease;
        }
        .search-box:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
    </style>
</head>
<body>
    <div class="leaderboard-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Header -->
                    <div class="leaderboard-card text-center">
                        <div class="row align-items-center mb-4">
                            <div class="col-md-4">
                                <div class="text-start">
                                    <a href="welcome.php" class="btn btn-home">
                                        <i class="fas fa-home me-2"></i>Home
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h1 class="display-5 fw-bold mb-0">
                                        <i class="fas fa-trophy text-warning me-2"></i>
                                        <span class="topic-badge"><i class="fas fa-shield-alt me-1"></i>OWASP Top 10</span>
                                        <span class="topic-badge"><i class="fab fa-linux me-1"></i>Kali Linux</span>
                                        Leaderboard
                                    </h1>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-end">
                                    <span class="badge bg-primary fs-6">
                                        <i class="fas fa-users me-1"></i>
                                        <?php echo $stats['total_attempts']; ?> Attempts
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Statistics -->
                        <div class="row text-center mb-4">
                            <div class="col-md-3">
                                <div class="stat-card">
                                    <i class="fas fa-percentage fa-2x mb-2"></i>
                                    <div class="h5 mb-0"><?php echo round($stats['avg_percentage'], 1); ?>%</div>
                                    <small>Average Score</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card">
                                    <i class="fas fa-crown fa-2x mb-2"></i>
                                    <div class="h5 mb-0"><?php echo round($stats['highest_percentage'], 1); ?>%</div>
                                    <small>Highest Score</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card">
                                    <i class="fas fa-clock fa-2x mb-2"></i>
                                    <div class="h5 mb-0"><?php echo round($stats['avg_time'] / 60, 1); ?>m</div>
                                    <small>Avg. Time</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card">
                                    <i class="fas fa-fire fa-2x mb-2"></i>
                                    <div class="h5 mb-0"><?php echo count($result); ?></div>
                                    <small>Top Players</small>
                                </div>
                            </div>
                        </div>

                        <?php if (isset($_SESSION['username']) && $user_best_score): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-user me-2"></i>
                                <strong>Your Best Score:</strong> <?php echo round($user_best_score['best_percentage'], 1); ?>% 
                                (<?php echo round($user_best_score['best_time'] / 60, 1); ?> minutes)
                            </div>
                        <?php endif; ?>

                        <?php if ($currentTaker): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-user-clock me-2"></i>
                                <strong>Currently Taking Quiz:</strong> <?php echo htmlspecialchars($currentTaker['username']); ?><br>
                                <small>Started at: <?php echo date('g:i A', strtotime($currentTaker['start_time'])); ?></small>
                            </div>
                        <?php endif; ?>

                        <!-- Search -->
                        <div class="row mb-4">
                            <div class="col-md-6 mx-auto">
                                <input type="text" 
                                       class="form-control search-box" 
                                       id="searchBox" 
                                       placeholder="Search by username..."
                                       onkeyup="searchLeaderboard()">
                            </div>
                        </div>
                    </div>

                    <!-- Leaderboard Table -->
                    <div class="leaderboard-card">
                        <div class="table-responsive">
                            <table class="table" id="leaderboardTable">
                                <thead>
                                    <tr>
                                        <th>Rank</th>
                                        <th>Username</th>
                                        <th>Score</th>
                                        <th>Percentage</th>
                                        <th>Time</th>
                                        <th>Grade</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($result)) {
                                        $rank = 1;
                                        foreach($result as $row) {
                                            $rank_class = 'rank-normal';
                                            $rank_icon = $rank;
                                            
                                            if ($rank == 1) {
                                                $rank_class = 'trophy-gold';
                                                $rank_icon = '<i class="fas fa-trophy"></i>';
                                            } elseif ($rank == 2) {
                                                $rank_class = 'trophy-silver';
                                                $rank_icon = '<i class="fas fa-medal"></i>';
                                            } elseif ($rank == 3) {
                                                $rank_class = 'trophy-bronze';
                                                $rank_icon = '<i class="fas fa-award"></i>';
                                            }
                                            
                                            $grade_class = '';
                                            switch($row['grade']) {
                                                case 'Excellent!': $grade_class = 'grade-excellent'; break;
                                                case 'Very Good!': $grade_class = 'grade-verygood'; break;
                                                case 'Good!': $grade_class = 'grade-good'; break;
                                                case 'Fair': $grade_class = 'grade-fair'; break;
                                                default: $grade_class = 'grade-poor'; break;
                                            }
                                            
                                            $time_minutes = floor($row['time_taken'] / 60);
                                            $time_seconds = $row['time_taken'] % 60;
                                            $time_display = $time_minutes . ':' . str_pad($time_seconds, 2, '0', STR_PAD_LEFT);
                                            
                                            $date = new DateTime($row['quiz_date']);
                                            $date_display = $date->format('M j, Y');
                                            
                                            echo "<tr class='leaderboard-row'>";
                                            echo "<td><div class='{$rank_class}'>{$rank_icon}</div></td>";
                                            echo "<td><strong>" . htmlspecialchars($row['username']) . "</strong></td>";
                                            echo "<td>{$row['score']}/{$row['total_questions']}</td>";
                                            echo "<td><strong>{$row['percentage']}%</strong></td>";
                                            echo "<td><i class='fas fa-clock me-1'></i>{$time_display}</td>";
                                            echo "<td><span class='grade-badge {$grade_class}'>{$row['grade']}</span></td>";
                                            echo "<td><small>{$date_display}</small></td>";
                                            echo "</tr>";
                                            
                                            $rank++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='7' class='text-center text-muted'>No quiz attempts yet. Be the first to take the quiz!</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="welcome.php" class="btn btn-home">
                                <i class="fas fa-play me-2"></i>Take Quiz Now
                            </a>
                            <button class="btn btn-outline-secondary ms-2" onclick="window.print()">
                                <i class="fas fa-print me-2"></i>Print Leaderboard
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function searchLeaderboard() {
            const input = document.getElementById('searchBox');
            const filter = input.value.toUpperCase();
            const table = document.getElementById('leaderboardTable');
            const rows = table.getElementsByTagName('tr');
            
            for (let i = 1; i < rows.length; i++) {
                const usernameCell = rows[i].getElementsByTagName('td')[1];
                if (usernameCell) {
                    const usernameText = usernameCell.textContent || usernameCell.innerText;
                    if (usernameText.toUpperCase().indexOf(filter) > -1) {
                        rows[i].style.display = '';
                    } else {
                        rows[i].style.display = 'none';
                    }
                }
            }
        }
        
        // Auto-refresh leaderboard every 30 seconds
        setInterval(() => {
            location.reload();
        }, 30000);
    </script>
</body>
</html>
