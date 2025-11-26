<?php
    $flash = $data['flash'] ?? [];
    $users = $data['users'] ?? [];
?>
<div class="mb-4">
    <div class="bg-white rounded-3 shadow content-box">
        <div class="p-3 p-md-4 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="m-0">Users</h5>
        </div>
        <div class="p-3 p-md-4">
            <?php if (!empty($flash['errors'])): ?>
                <div class="alert alert-danger mb-3">
                    <?php echo implode('<br>', array_map('htmlspecialchars', $flash['errors'])); ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($flash['success'])): ?>
                <div class="alert alert-success mb-3">
                    <?php echo htmlspecialchars($flash['success']); ?>
                </div>
            <?php endif; ?>
            <div class="table-responsive">
                <table class="table align-middle m-0">
                    <thead>
                        <tr>
                            <th style="width:56px">#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">Belum ada pengguna.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $index => $user): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td>
                                <?php
                                    $name = $user['full_name'] ?? 'User';
                                    $initial = strtoupper(substr($name, 0, 1));
                                ?>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:32px;height:32px;">
                                        <?php echo $initial; ?>
                                    </div>
                                    <div><?php echo htmlspecialchars($name); ?></div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span class="badge <?php echo strtolower($user['role_name']) === 'admin' ? 'bg-dark' : 'bg-light text-dark'; ?>">
                                    <?php echo htmlspecialchars($user['role_name'] ?? '—'); ?>
                                </span>
                            </td>
                            <td class="text-end align-middle">
                                <div class="d-inline-flex gap-2 flex-wrap justify-content-end">
                                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo APP_PATH; ?>/Users/edit/<?php echo (int) $user['id']; ?>">Edit</a>
                                    <form method="POST" action="<?php echo APP_PATH; ?>/Users/delete/<?php echo (int) $user['id']; ?>" onsubmit="return confirm('Hapus user ini?');">
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
