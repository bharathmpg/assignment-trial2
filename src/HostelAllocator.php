<?php

namespace App;

use Exception;

class HostelAllocator
{
    /**
     * Allocates a room for a student.
     * 
     * @param string $studentName Name of the student
     * @param string $gender 'M' or 'F'
     * @param int $year 1, 2, or 3
     * @param array $currentRooms Existing room allocations
     * @return string The allocated room ID (e.g., 'M-101', 'F-205')
     */
    public function allocateRoom(string $studentName, string $gender, int $year, array &$currentRooms): string
    {
        // FIX 1: Handle case-insensitive gender by converting to uppercase
        $genderUpper = strtoupper($gender);
        $wingPrefix = ($genderUpper == 'M') ? 'M-' : 'F-';
        
        // Determine capacity based on year
        $capacity = 4; 
        if ($year == 1) {
            $capacity = 4;
        } elseif ($year == 2) {
            // FIX 3: Second year should have capacity of 2, not 3
            $capacity = 2; 
        } elseif ($year == 3) {
            // FIX 2: Third year students get single rooms (capacity 1)
            $capacity = 1;
        }

        // Find an existing room in the correct wing with available capacity
        foreach ($currentRooms as $roomId => $occupants) {
            // FIX 4: Use str_starts_with for strict prefix checking
            if (str_starts_with($roomId, $wingPrefix)) {
                if (count($occupants) < $capacity) {
                    $currentRooms[$roomId][] = $studentName;
                    return $roomId;
                }
            }
        }

        // Create a new room if none available
        $newRoomNumber = count($currentRooms) + 101;
        $newRoomId = $wingPrefix . $newRoomNumber;
        
        $currentRooms[$newRoomId] = [$studentName];
        return $newRoomId;
    }
}
