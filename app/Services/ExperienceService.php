<?php

namespace App\Services;

use App\Enums\ExperienceType;
use App\Models\Experience;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

/**
 * The work behind saving and deleting experiences. It takes values named like the columns and
 * does not check them: that is the job of the request that calls it.
 */
class ExperienceService
{
    public function __construct(private readonly ExperienceImageService $images) {}

    /**
     * Create an experience for the user.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws ConflictHttpException (409) when the user already has the most allowed
     */
    public function create(User $user, array $data): Experience
    {
        return DB::transaction(function () use ($user, $data) {
            // Locking the user's row makes two saves at once wait for each other, so both
            // cannot see 14 and make 16. (SQLite ignores the lock.)
            User::whereKey($user->id)->lockForUpdate()->first();

            if ($user->experiences()->count() >= Experience::MAX_PER_USER) {
                throw new ConflictHttpException(
                    'You have reached the limit of '.Experience::MAX_PER_USER.' experiences.'
                );
            }

            $experience = $user->experiences()->make(['details' => [], ...$data]);

            // Only freelance work has a layout.
            if ($experience->type !== ExperienceType::Freelance) {
                $experience->kind = null;
            }

            $experience->save();

            return $experience;
        });
    }

    /**
     * Change an experience. Its type and layout are fixed once saved, so they are ignored.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Experience $experience, array $data): Experience
    {
        $experience->update(Arr::except($data, ['type', 'kind']));

        return $experience;
    }

    /**
     * Choose which experiences the Profile page shows, in order: the first id gets place 1.
     * An empty list shows none. The ids are not checked here (the request checks that they are
     * the user's own and at most 3).
     *
     * @param  array<int, int>  $ids
     */
    public function showOnProfile(User $user, array $ids): void
    {
        DB::transaction(function () use ($user, $ids) {
            // Clear first: the unique index would refuse two rows in one place while swapping.
            $user->experiences()->update(['profile_position' => null]);

            foreach (array_values($ids) as $index => $id) {
                $user->experiences()->whereKey($id)->update(['profile_position' => $index + 1]);
            }
        });
    }

    /** Delete an experience. The database removes its picture rows; the files go after. */
    public function delete(Experience $experience): void
    {
        $experience->delete();
        $this->images->deleteFiles($experience);
    }
}
