<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserImage>
 */
class UserImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $unsplashImageUrls = [
            'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1534528741775-53994a69daeb?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1502823403493-85f7823f7734?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1520854221257-18497a7605f6?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1529626465324-bd34a742a2af?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1544005313-94ddf0286df2?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1507003211169-e69adba4c202?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1521572265502-d981882a1782?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1503185912284-5271ff81b9a8?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1520341924639-6617a80b1e42?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1502685104226-ee32379fef17?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1517565495574-c276b1580251?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1504257404746-10777e039b56?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1519085360753-af02914f7107?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1542909168-82c72e27b469?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1520786015505-a3d21b7a2d4b?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1529111293708-412cc491b920?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1519782806227-2c5e5261309f?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1521575218764-88aa3807b5a5?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1521228271037-3e11059f074d?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1533038590-e7379be9d4a2?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1507914715569-42b36b51d522?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
            'https://images.unsplash.com/photo-1502759683297-b2e1e3b7b257?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwzNjU2MTd8MHwxfGFsbHwxfHx8fHx8fHwxNjQyNzA4NDEz&ixlib=rb-1.2.1&q=80&w=1080',
        ];

        return [
            'user_id' => \App\Models\User::factory(),
            'image_url' => $unsplashImageUrls[array_rand($unsplashImageUrls)],
            'order' => fake()->numberBetween(0, 5),
        ];
    }
}
