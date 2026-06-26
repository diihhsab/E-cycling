<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="page-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0">Update participant score</h1>
                <a class="btn btn-outline-primary" href="view_participants_edit_delete.php">Back</a>
            </div>
            <form action="edit_participant.php" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="firstname">Participant firstname</label>
                        <input class="form-control" type="text" id="firstname" name="firstname" disabled value="<?php echo htmlspecialchars($row['firstname']); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="surname">Participant surname</label>
                        <input class="form-control" type="text" id="surname" name="surname" disabled value="<?php echo htmlspecialchars($row['surname']); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="power_output">Power output in watts</label>
                        <input class="form-control" type="number" step="0.01" id="power_output" name="power_output" value="<?php echo htmlspecialchars($row['power_output']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="distance_travelled">Distance in KM</label>
                        <input class="form-control" type="number" step="0.01" id="distance_travelled" name="distance_travelled" value="<?php echo htmlspecialchars($row['distance']); ?>" required>
                    </div>
                </div>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
                <button class="btn btn-primary mt-4" type="submit">Update this rider</button>
            </form>
        </div>
    </div>
</div>
